"""Importar PDF abiertos sobre Junín desde DSpace UNCP y registrar sus fichas en Laravel."""
from concurrent.futures import ThreadPoolExecutor
from datetime import date
from pathlib import Path
import hashlib
import json
import re
import shutil
import subprocess
import threading
import time
import unicodedata

import pymupdf
import requests
from requests.adapters import HTTPAdapter
from urllib3.util.retry import Retry

ROOT = Path(__file__).resolve().parents[2]
FOLDER = ROOT / 'storage/app/private/fuentes/uncp'
API = 'https://repositorio.uncp.edu.pe/server/api'
TARGET = 10_000_000_000
LOCAL = threading.local()
LOCK = threading.Lock()
seen_hashes = set()
total = 0
errors = 0

def http():
    if not hasattr(LOCAL, 'session'):
        session = requests.Session()
        retry = Retry(total=2, backoff_factor=1, status_forcelist=[429, 502, 503, 504])
        session.mount('https://', HTTPAdapter(max_retries=retry))
        LOCAL.session = session
    return LOCAL.session

def get_json(url, **params):
    response = http().get(url, params=params, timeout=(12, 45))
    response.raise_for_status()
    return response.json()

def flat(value):
    return ''.join(ch for ch in unicodedata.normalize('NFD', value.lower()) if not unicodedata.combining(ch))

def fields(item, key):
    return [row['value'].strip() for row in item['metadata'].get(key, []) if row.get('value')]

def original_pdf(item):
    bundles = get_json(item['_links']['bundles']['href'], embed='bitstreams')['_embedded']['bundles']
    for bundle in bundles:
        if bundle['name'] != 'ORIGINAL':
            continue
        streams = bundle.get('_embedded', {}).get('bitstreams')
        if isinstance(streams, dict):
            streams = streams.get('_embedded', {}).get('bitstreams', [])
        if streams is None:
            streams = get_json(bundle['_links']['bitstreams']['href'])['_embedded']['bitstreams']
        options = [s for s in streams if s['name'].lower().endswith('.pdf') and not re.search('similitud|autorizaci|turnitin|reporte|licencia', flat(s['name']))]
        if options:
            return max(options, key=lambda s: s['sizeBytes'])

def process(item):
    global total, errors
    path = FOLDER / (item['uuid'] + '.pdf')
    partial = path.with_suffix('.part')
    try:
        if total >= TARGET or path.with_suffix('.json').exists():
            return
        if item.get('withdrawn') or not any('c_abf2' in r or 'openaccess' in r.lower() for r in fields(item,'dc.rights')):
            return
        summary = ' '.join(fields(item,'dc.description.abstract'))
        subject = ', '.join(fields(item,'dc.subject'))
        area = flat(item['name']+' '+summary+' '+subject)
        if not summary or not re.search(r'\b(junin|huancayo|mantaro|chanchamayo|chupaca|jauja|satipo|tarma|yauli|concepcion)\b',area):
            return
        stream = original_pdf(item)
        if not stream or shutil.disk_usage(FOLDER).free < stream['sizeBytes']+3_000_000_000:
            return
        checksum = stream['checkSum']
        key = checksum['value'].lower()
        with LOCK:
            if key in seen_hashes:
                return
            seen_hashes.add(key)
        with http().get(stream['_links']['content']['href'], stream=True, timeout=(12,90)) as response:
            response.raise_for_status()
            digest = hashlib.new(checksum['checkSumAlgorithm'].lower().replace('-',''))
            with partial.open('wb') as output:
                for chunk in response.iter_content(1024*512):
                    output.write(chunk)
                    digest.update(chunk)
        if digest.hexdigest()!=key or partial.stat().st_size != stream['sizeBytes']:
            raise ValueError('Archivo incompleto')
        with pymupdf.open(partial) as doc:
            if not doc.is_pdf or len(doc)==0:
                raise ValueError('PDF inválido')
        partial.replace(path)
        issued = (fields(item,'dc.date.issued') or [''])[0]
        try:
            source_date = date.fromisoformat(issued).isoformat()
        except ValueError:
            source_date = None
        record = dict(title=item['name'][:255], author=(', '.join(fields(item,'dc.contributor.author')) or 'UNCP')[:255],
                      type='Tesis y repositorios', topic=(subject or item['name'])[:255], territory='Junín',
                      url='https://repositorio.uncp.edu.pe/items/'+item['uuid'], source_date=source_date,
                      summary=('Resumen del repositorio UNCP. '+summary)[:12000], file='fuentes/uncp/'+path.name)
        subprocess.run(['php', str(ROOT/'database/data/importar-fuentes.php')],input=json.dumps(record).encode(),cwd=ROOT,check=True)
        path.with_suffix('.json').write_text(json.dumps(dict(source=record['url'],bytes=path.stat().st_size,checksum=key),indent=2),encoding='utf8')
        with LOCK:
            total += path.stat().st_size
    except Exception as error:
        with LOCK:
            errors += 1
            if errors < 6 or errors % 50==0:
                print('Incidencia:', type(error).__name__, str(error)[:200],flush=True)
    finally:
        partial.unlink(missing_ok=True)

def main():
    global total
    FOLDER.mkdir(exist_ok=True, parents=True)
    for manifest in FOLDER.glob('*.json'):
        entry=json.loads(manifest.read_text(encoding='utf8'))
        if manifest.with_suffix('.pdf').is_file() and manifest.with_suffix('.pdf').stat().st_size==entry['bytes']:
            seen_hashes.add(entry['checksum'])
            total+=entry['bytes']
    page=0
    with ThreadPoolExecutor(max_workers=4) as pool:
        while total<TARGET:
            result=get_json(API+'/discover/search/objects',query='Junín OR Huancayo OR Mantaro OR Satipo OR Chanchamayo',size=40,page=page,dsoType='item')['_embedded']['searchResult']
            for _ in pool.map(process,[o['_embedded']['indexableObject'] for o in result['_embedded'].get('objects',[])]):
                pass
            print(f'Página {page+1}: {total:,} bytes de PDF verificados. Incidencias: {errors}',flush=True)
            page+=1
            if page>=result['page']['totalPages'] or (total==0 and errors>=30):
                break
            time.sleep(.4)
    return 0 if total>=TARGET else 1

if __name__=='__main__':
    raise SystemExit(main())
