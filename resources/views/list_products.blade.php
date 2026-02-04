<!DOCTYPE html>
<html lang="en">
  <head> 
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Purple Admin</title>
    <!-- plugins:css -->
     @include('header')

     <link rel="stylesheet" 
          href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    <style>
        table {
            width: 100%;
            font-size: 12px;
        }
        th, td {
            padding: 5px;
        }
        th {
            background: #f2f2f2;
        }
    </style>
  </head>
  <body>
    <div class="container-scroller">
      <!-- partial:../../partials/_navbar.html -->
@include('navbar')
      <!-- partial -->
      <div class="container-fluid page-body-wrapper">
        <!-- partial:../../partials/_sidebar.html -->
         @include('sidebar')
        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title"> List Products </h3>
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="#">Products</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Add Products</li>
                </ol>
              </nav>
            </div>
            <div class="row">
              <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Products


                    </h4>
                    <p class="card-description"> <a href="add_products" class="btn btn-secondary" role="button">Add Products</a>
                    </p>

<table class="table table-striped" id="productsTable">
    <!-- <thead>
      <tr>
        <th>
            id

        </th>

        <th>
            product_name

        </th>

        <th>
            product_price

        </th>

        <th>
            product_desccription

        </th>

        <th>
            product_image

        </th>

        <th>Action</th>

     </tr>
     
    </thead>
-->

<thead>
<tr>
    <td>ID</td>
    <td>Name</td>
    <td>Price</td>
    <td>Description</td>
    <td>Action</td>
</tr>
</thead>
    <tbody>
        @foreach($products as $product)
           
              <?php $product = $product->toArray();

              ?>
               <tr>
                <td><?php echo($product['id']); ?></td>
                <td><?php echo($product['product_name']); ?></td>
                <td><?php echo($product['product_price']); ?></td>
                <td><?php echo($product['product_desccription']); ?></td>
                
                <td>
        <a href="/edit_products/<?php echo($product['id']); ?>">         
   <i class="fa fa-edit"></i></a> |
    <a href="/view_products/<?php echo($product['id']); ?>"><i class="fa fa-eye" aria-hidden="true"></i></a>

| <form action="{{ route('products.destroy', $product['id']) }}"
      method="POST"
      class="d-inline"
      onsubmit="return confirm('Are you sure?')">
    @csrf
    @method('DELETE')

    <button type="submit" class="btn btn-sm btn-danger">
        <i class="fa fa-trash"></i>
    </button>
</form>


                </td>
            </tr>
        @endforeach
    </tbody>
</table>


                   
                  </div>
                </div>
              </div>
              <div class="col-lg-12 grid-margin stretch-card">
               
              </div>
            </div>
          </div>
          <!-- content-wrapper ends -->
          <!-- partial:../../partials/_footer.html -->
          <footer class="footer">
            <div class="d-sm-flex justify-content-center justify-content-sm-between">
              <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Copyright © 2023 <a href="https://www.bootstrapdash.com/" target="_blank">BootstrapDash</a>. All rights reserved.</span>
              <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">Hand-crafted & made with <i class="mdi mdi-heart text-danger"></i></span>
            </div>
          </footer>
          <!-- partial -->
        </div>
        <!-- main-panel ends -->
      </div>
      <!-- page-body-wrapper ends -->
    </div>


<!-- jQuery -->



    @include('footer')

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Datatable JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
    $(document).ready(function() {
        $('#productsTable').DataTable({
            pageLength: 50,   // Show 50 rows
               // Vertical scroll
        });
    });
</script>
  </body>
</html>