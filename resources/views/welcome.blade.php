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
                <h5>Posts</h5>
                <span id="successMg"></span>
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
                        <span id="titleError"></span>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" row="4"></textarea>
                        <span id="descError"></span>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Submit</button>
                </form>

            </div>
        </div>
    </div>
    
    <!-- Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Post</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form name="editForm" id="editModal">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" id="title" class="form-control">
                            <span id="titleError"></span>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" row="4"></textarea>
                            <span id="descError"></span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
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
        function fetchPosts() {
             axios.get('/api/posts')
                  .then(response => {
                    var tableBody = document.getElementById('tableBody');
                    tableBody.innerHTML = '';

                    response.data.forEach(item => {
                        tableBody.innerHTML +=
                        '<tr>'+
                            '<td>'+item.id+'</td>'+
                            '<td>'+item.title+'</td>'+
                            '<td>'+item.description+'</td>'+
                            '<td>'+
                                '<button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#editModal" onclick="editBtn('+item.id+')">Edit</button>'+
                                '<button class="btn btn-sm btn-danger ms-1" onclick="deleteBtn('+item.id+')">Delete</button>'+
                            '</td>'+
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
        }
        fetchPosts();
        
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
                    console.log(response.data);
                    if(response.data.msg == 'Data created Sucessfully'){
                        document.getElementById('successMg').innerHTML = '<div class="alert alert-success alert-dismissible fade show" role="alert"><strong>'+response.data.msg+'</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
                        myForm.reset();
                    }else{
                        var titleError = document.getElementById('titleError');
                        var descError = document.getElementById('descError');

                        titleError.innerHTML = titleInput.value == '' ? '<i class="text-danger">'+response.data.msg.title+'</i>' : '';

                        descError.innerHTML = descriptionInput.value == '' ? '<i class="text-danger">'+response.data.msg.description+'</i>' : '';
                    }
                })
                .catch(err => {
                    console.log(err.response);
                });
            console.log(titleInput.value);
        }

        // EDIT & UPDATE
        var editForm = document.forms['editForm'];
        var editTitleInput = editForm['title'];
        var editDescInput = editForm['description'];
        var postIdToUpdate;

        // EDIT
        function editBtn(postId){
            postIdToUpdate = postId;
            axios.get('api/posts/'+postId)
                 .then(response => {
                    console.log(response.data.title, response.data.description);
                    editTitleInput.value = response.data.title;
                    editDescInput.value = response.data.description;
                 })
                 .catch(err => console.log(err));
        }

        // UPDATE
        editForm.onsubmit = function(event){
            event.preventDefault();
            axios.put('api/posts/'+postIdToUpdate, {
                title: editTitleInput.value,
                description: editDescInput.value,
                })
                 .then(response => {
                    console.log(response);
                    document.getElementById('successMg').innerHTML = '<div class="alert alert-success alert-dismissible fade show" role="alert"><strong>'+response.data.msg+'</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';

                    const editModalEl = document.getElementById('editModal');
                    const editModal = bootstrap.Modal.getOrCreateInstance(editModalEl);
                    document.activeElement?.blur();
                    editModal.hide();

                    fetchPosts();
                 })
                 .catch(err => console.log(err));
        }

        // DELETE
        function deleteBtn(postId) {
            axios.delete('api/posts/'+postId)
                 .then(res => {
                    console.log(response.data.msg);
                    document.getElementById('successMg').innerHTML = '<div class="alert alert-success alert-dismissible fade show" role="alert"><strong>'+response.data.msg+'</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
                 })
                 .catch(err => console.log(err));
        }
    </script>
</body>
</html>
