@extends('admin.layout.structure')
@section('content')

<div class="container">
  <h2>Vertical (basic) form</h2>
  <form action="{{ url('edit_product/'.$data->id) }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
      <label for="name">Name:</label>
      <input type="text" value="{{$data->name}}" class="form-control" id="name" placeholder="Enter name" name="name">
    </div>
    <div class="form-group">
      <label for="description">Description:</label>
      <input type="text" value="{{$data->description}}" class="form-control" id="description" placeholder="Enter description" name="description">
    </div>
    <div class="form-group">
      <label for="price">Price:</label>
      <input type="number" value="{{$data->price}}" class="form-control" id="price" placeholder="Enter price" name="price">
    </div>
    <div class="mb-3">
        <label>Current Image:</label><br>
        <img src="{{ url('upload/product/'.$data->image) }}" width="100"><br><br>
        <label for="image">Change Image:</label>
        <input type="file" name="image" value="{{$data->image}}">
    </div>
    
    <button type="submit" name="update" class="btn btn-default">Submit</button>
  </form>
</div>
@endsection
