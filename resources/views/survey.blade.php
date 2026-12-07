@extends('layout') @section('title','Compartir mi inquietud') @section('content')
<p class="eyebrow top">Participación ciudadana</p><h1>Comparte tu inquietud</h1><div class="surveygrid"><aside><ol id="steps">@foreach(config('listening.steps') as $title=>$fields)<li>{{$title}}</li>@endforeach</ol></aside>
<form method="post" id="survey" class="panel">@csrf
@foreach(config('listening.steps') as $title=>$fields)<fieldset class="step"><legend>{{$title}}</legend><p class="muted">Los campos con * son obligatorios.</p>
@foreach($fields as $key=>[$label,$type])
@php($required=!in_array($key,['nombre_grupo','whatsapp','email']))
<div class="field" data-key="{{$key}}">
@if($key==='autoriza')<p class="notice">{{config('listening.consent')}}</p><p>Si eliges «No», solo se registra esa decisión y se descartan las respuestas y el contacto.</p>@endif
<label for="{{$key}}">{{$label}} {{$required?'*':'(opcional)'}}</label>
@if($key==='afectados')<div class="choices" role="group" aria-label="{{$label}}">@foreach($type as $opt)<label><input type="checkbox" name="afectados[]" value="{{$opt}}" @checked(in_array($opt,(array)old($key,[])))>{{$opt}}</label>@endforeach</div>
@elseif(is_array($type)||in_array($type,['province','district']))<select name="{{$key}}" id="{{$key}}" required data-old="{{is_string(old($key))?old($key):''}}"><option value="">Selecciona una opción</option>@foreach(is_array($type)?$type:($type==='province'?$territories->keys():[]) as $opt)<option @selected(old($key)===$opt)>{{$opt}}</option>@endforeach</select>
@elseif($type==='long')<textarea id="{{$key}}" name="{{$key}}" rows="4" maxlength="5000" required>{{is_string(old($key))?old($key):''}}</textarea>
@else<input id="{{$key}}" name="{{$key}}" type="{{$type}}" value="{{is_string(old($key))?old($key):''}}" maxlength="255" @required($required)>@endif
@if(isset(config('listening.other')[$key]))<label class="other" hidden>Especifica cuál<input name="{{$key}}_detalle" maxlength="255" value="{{is_string(old($key.'_detalle'))?old($key.'_detalle'):''}}"></label>@endif
@error($key)<small class="error">{{$message}}</small>@enderror</div>
@endforeach
@if($loop->last)<p id="contact-tip" class="notice" hidden>Podrás enviar tu inquietud sin contacto, pero el equipo no podrá comunicarse contigo.</p>@endif</fieldset>@endforeach
<div class="actions"><button type="button" id="prev" class="outline">Atrás</button><button type="button" id="next">Siguiente</button><button id="submit">Enviar inquietud</button></div><button type="button" class="quiet clear" id="clear">Borrar formulario</button></form></div>
@endsection @push('scripts')<script>const territories={{Illuminate\Support\Js::from($territories)}};const firstError={{Illuminate\Support\Js::from($errors->keys()[0]??'')}};</script><script src="/survey.js"></script>@endpush
