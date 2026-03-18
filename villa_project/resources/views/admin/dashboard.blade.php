
@extends('admin.layout.structure')

@section('content')
<div class="container">
    <a href="add_product" class="btn btn-primary">Add Product</a>
  <h2>Admin Panel</h2><br>
  <table class="table">
    <thead>
      <tr>
        <th>Id</th>
        <th>Name</th>
        <th>Description</th>
        <th>Price</th>
        <th>Image</th>
        <th>Actions</th>
      </tr>
    </thead>
    
    <tbody>
        @foreach($prod_arr as $data)
      <tr>
        <td>{{$data->id}}</td>
        <td>{{$data->name}}</td>
        <td>{{$data->description}}</td>
        <td>{{$data->price}}</td>
        <td><img src="{{ url('upload/product/'.$data->image) }}" alt="Image" style="width: 100px; height: auto;"></td>
        <td><a href="{{ url('edit_product/'.$data->id) }}" class="btn btn-success">Edit</a></td>
        <td><a href="{{ url('delete_product/'.$data->id) }}" class="btn btn-danger">Delete</a></td>
      </tr>
       @endforeach
    </tbody>
   
  </table>
</div>
@endsection