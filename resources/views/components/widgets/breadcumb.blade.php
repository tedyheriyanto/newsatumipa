@php
$index = 0;
$count_array = count($titles);
@endphp
<div class="page-meta">
    <nav class="breadcrumb-style-one" aria-label="breadcrumb">
        <ol class="breadcrumb">
            @foreach($titles as $url => $title)
            <li class="breadcrumb-item {{($index == $count_array-1) ? 'active' : ''}}" >
                <a @php echo ($index == $count_array-1) ? '' : "href='$url'"  @endphp>{{$title}}</a></li>
            @php $index++ @endphp
            @endforeach
        </ol>
    </nav>
</div>