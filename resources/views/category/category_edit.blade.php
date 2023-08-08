@if(isset($category_info->category_name))
<div class="card-header bg-green bg-inverse">
    <h4>Edit Info</h4>
    <ul class="card-actions">
      <li>
        <button data-dismiss="modal" type="button"><i class="ion-close"></i></button>
      </li>
    </ul>
</div>
<div class="card-block">
    <form class="form-horizontal m-t-sm" action="{{ route ('category_update') }}" method="post">
      @csrf
      <input type="hidden" id="id" name="id" value="{{$category_info->id}}">
      <div class="form-group">
        <div class="col-xs-12">
          <div class="form-material">
            <input class="form-control" type="text" id="category_name" name="category_name" value="{{$category_info->category_name}}">
            <label for="material-gridf">Category Title</label>
          </div>
        </div>
        <div class="col-xs-12">
          <div class="form-material">
            <input class="form-control" type="text" id="description" name="description" value="{{$category_info->description}}">
            <label for="material-gridf">Description</label>
          </div>
        </div>
        <div class="col-xs-12">
          <div class="form-material">
            <select class="form-control" id="status" name="status" size="1">
              <option value="">select one...</option>
              <option value="Active" {{($category_info->status === 'Active') ? 'Selected' : ''}}>Active</option>
              <option value="Inactive" {{ $category_info->status == "Inactive" ? 'selected' : '' }}>Inactive</option>
            </select>
            <label for="status">Status</label>
          </div>
        </div>
      </div>
      <div class="form-group m-b-0">
        <div class="col-sm-9">
          <button class="btn btn-app" type="submit">Update</button>
        </div>
      </div>
    </form>
    <br>
  </div>
  @endif