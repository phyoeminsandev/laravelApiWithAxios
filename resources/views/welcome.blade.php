<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Api With Axios</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"           integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <style>
        body{
            padding-top: 50px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <h4>Posts</h4>
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        
                    </tbody>
                </table>
            </div>
            <div class="col-md-4">
                <span id="successMg"></span>
                <h5>Create Posts</h5>
                <form id="myForm">
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" id="title" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" row="4"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Submit</button>
                </form>

            </div>
        </div>
    </div>
    
    <!-- Bootstrap 5 JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-4.0.0.slim.js" integrity="sha256-M+GjhMBfXikM1izMplICCTscIj5hzPCp6uDzaypxtgg=" crossorigin="anonymous"></script>
    <!-- AXIOS Link -->
    <script src="https://cdn.jsdelivr.net/npm/axios@1.20.0/dist/axios.min.js"></script>
    <script>
        // READ
        axios.get('/api/posts')
             .then(response => {
                var tableBody = document.getElementById('tableBody');

                response.data.forEach(item => {
                    tableBody.innerHTML +=
                    '<tr>'+
                        '<td>'+item.id+'</td>'+
                        '<td>'+item.title+'</td>'+
                        '<td>'+item.description+'</td>'+
                        '<td><button class="btn btn-sm btn-success">Edit</button><button class="btn btn-sm btn-danger ms-1">Delete</button></td>'+
                    '</tr>';
                });
            })
             .catch(err => {
                console.log(err.response);
                console.log(err.response.status);
                // console.log(err.response.statusText);
                // console.log(err.response.config.url);
                // console.log(err.response.config.method);
                
                if(err.response.status == 404){
                    console.log(' " '+err.response.config.url+'" url is not found"');
                    
                }
             });

        // CREATE
        var myForm = document.forms['myForm'];
        var titleInput = myForm['title'];
        var descriptionInput = myForm['description'];

        myForm.onsubmit = function(e) {
            e.preventDefault();
            axios.post('/api/posts',{
                    title: titleInput.value,
                    description: descriptionInput.value,
                })
                .then(response => {
                    console.log(response);
                    document.getElementById('successMg').innerHTML = '<div class="alert alert-success alert-dismissible fade show" role="alert"><strong>'+response.data.msg+'</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
                })
                .catch(err => {
                    console.log(err.response);
                });
            console.log(titleInput.value);
            
        }
    </script>
</body>
</html>