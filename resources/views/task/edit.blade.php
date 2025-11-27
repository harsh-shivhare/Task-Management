<!DOCTYPE html>
<html lang="en">
<head>
  <title>Task|edit</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<div class="container">
  <h2> Task edit</h2>
 @if (session('success'))
                    <div class="alert alert-success" role="alert">
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true"><i class="fa fa-close"></i></span>
                        </button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger" role="alert">
                        {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true"><i class="fa fa-close"></i></span>
                        </button>
                    </div>
                @endif
  <form action="{{ route('task-store') }}" method ="post" >
  	@csrf
    <div class="form-group">
      <label for="title">Title:</label>
      <input type="text" class="form-control @error('title') is-invalid @enderror" placeholder="Enter title" name="title" maxlength="100" value="{{ old('title') }}">
       @if ($errors->has('title'))
        <span class="text-danger">{{ $errors->first('title') }}</span>
        @endif
    </div>
    <div class="form-group">
      <label for="descripation">Descripation:</label>
     <textarea name="descripation" class="form-control  @error('descripation') is-invalid @enderror" maxlength="5000" >{{ old('descripation') }}</textarea>
     @if ($errors->has('descripation'))
        <span class="text-danger">{{ $errors->first('descripation') }}</span>
        @endif
    </div>
    <button type="submit" class="btn btn-primary">Submit</button>
  </form>
</div>

</body>
</html>
