@props(['before'=>'','title'])
<div class="card">
    <div class="card-body style-4">
        {{$before}}
        <h5 class="card-title">{{$title}}</h5>
        <hr>
        {{$slot}}
    </div>
</div>