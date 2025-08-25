<h1>All Students Data</h1>

@foreach ($students as $data)

<h2>
    {{ $data->id }} |
    {{ $data->name }} |
    {{ $data->email }} |
    {{ $data->city_name }} 

</h2>
    
@endforeach