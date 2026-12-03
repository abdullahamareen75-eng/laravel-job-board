<div>
    <h1>job Board</h1>
    <h2>Welcome {{$name}}</h2>
    @foreach($jobs as $job)
        <div>{{ $job['title'] }}:{{ $job['salary'] }}</div>

    @endforeach
</div>
