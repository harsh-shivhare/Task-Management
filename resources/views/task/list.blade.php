

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Task|List</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
 
<?php  
//print_r($data);

   ?>
<div class="container">
<h2>Task List </h2> 

     <button type="submit" class="btn btn-primary" style="float:left;">Add</button>
    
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
  <table class="table">
    <thead>
      <tr>
        <th>Title</th>
        <th>Descripation</th>
        <th>Created at</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
   <?php 
    foreach ($data as $key => $value) {
    ?>
    <tr>
   
    <td> <?php echo $value['title'];  ?> </td> 
    <td> <?php echo $value['descripation'];  ?> </td>
    <td> <?php echo date('d-m-Y h:m',strtotime($value['created_at']));  ?> </td>
     <td> <a href="list.php" type="button" class="btn btn-primary">Updated</a>
          <a href="<?php echo url('task-delete',$value['id']);  ?>" type="button" class="btn btn-danger">Delete</a>
     </td>

    </tr>
   
   <?php    
     } 
   ?>
    </tbody>
  </table>


</div>

</body>
</html>


     