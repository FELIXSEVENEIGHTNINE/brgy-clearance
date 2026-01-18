@foreach($announcements as $ann)
<div>
<h3>{{ $ann->title }}</h3>
<p>{{ $ann->content }}</p>
<p>From {{ $ann->start_date }} to {{ $ann->end_date }}</p>
</div>
@endforeach
