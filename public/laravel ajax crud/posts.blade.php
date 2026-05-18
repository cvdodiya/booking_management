<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel 11 AJAX CRUD</title>
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center bg-white">
                    <h4 class="mb-0">Laravel 11 AJAX CRUD Operations</h4>
                    <button type="button" class="btn btn-primary" id="createNewPost">Add New Post</button>
                </div>
                <div class="card-body">
                    <div class="alert alert-success d-none" id="successAlert"></div>
                    <table class="table table-bordered table-striped" id="postsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Body</th>
                                <th width="200px">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Loaded via AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap Modal for Create/Edit -->
<div class="modal fade" id="postModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Create Post</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="postForm">
                <div class="modal-body">
                    <input type="hidden" id="post_id" name="post_id">
                    
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title">
                        <span class="text-danger error-text title_error"></span>
                    </div>

                    <div class="mb-3">
                        <label for="body" class="form-label">Body</label>
                        <textarea class="form-control" id="body" name="body" rows="4"></textarea>
                        <span class="text-danger error-text body_error"></span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="saveBtn">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    $(document).ready(function () {
        // Pass Laravel's CSRF token into headers natively for jQuery setups
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        fetchPosts();

        // 1. READ: Fetch posts from server
        function fetchPosts() {
            $.ajax({
                url: "{{ route('posts.fetch') }}",
                method: "GET",
                dataType: "json",
                success: function (response) {
                    let rows = '';
                    $.each(response.posts, function (key, value) {
                        rows += `<tr id="row_${value.id}">
                            <td>${value.id}</td>
                            <td>${value.title}</td>
                            <td>${value.body}</td>
                            <td>
                                <button class="btn btn-sm btn-info editPost" data-id="${value.id}">Edit</button>
                                <button class="btn btn-sm btn-danger deletePost" data-id="${value.id}">Delete</button>
                            </td>
                        </tr>`;
                    });
                    $('#postsTable tbody').html(rows);
                }
            });
        }

        // Open structural Modal for writing a post
        $('#createNewPost').click(function () {
            $('#post_id').val('');
            $('#postForm').trigger("reset");
            $('.error-text').text('');
            $('#modalTitle').html("Create New Post");
            $('#postModal').modal('show');
        });

        // 2. CREATE & UPDATE: Submit validation logic
        $('#postForm').on('submit', function (e) {
            e.preventDefault();
            $('.error-text').text('');
            
            let id = $('#post_id').val();
            let url = id ? `/posts/${id}/update` : "{{ route('posts.store') }}";
            let method = id ? "PUT" : "POST";

            $.ajax({
                url: url,
                method: method,
                data: $(this).serialize(),
                dataType: "json",
                success: function (response) {
                    if (response.success) {
                        $('#postForm').trigger("reset");
                        $('#postModal').modal('hide');
                        fetchPosts();
                        showAlert(response.message);
                    }
                },
                error: function (xhr) {
                    if (xhr.status === 422) { // Backend Validation Errors
                        let errors = xhr.responseJSON.errors;
                        $.each(errors, function (key, val) {
                            $('.' + key + '_error').text(val[0]);
                        });
                    }
                }
            });
        });

        // 3. EDIT state mapping: Grab single collection
        $('body').on('click', '.editPost', function () {
            let id = $(this).data('id');
            $('.error-text').text('');
            
            $.get(`/posts/${id}/edit`, function (data) {
                $('#modalTitle').html("Edit Post");
                $('#post_id').val(data.post.id);
                $('#title').val(data.post.title);
                $('#body').val(data.post.body);
                $('#postModal').modal('show');
            });
        });

        // 4. DELETE routine
        $('body').on('click', '.deletePost', function () {
            let id = $(this).data('id');
            if (confirm("Are you sure you want to delete this post?")) {
                $.ajax({
                    url: `/posts/${id}/delete`,
                    method: "DELETE",
                    success: function (response) {
                        if (response.success) {
                            fetchPosts();
                            showAlert(response.message);
                        }
                    }
                });
            }
        });

        function showAlert(msg) {
            $('#successAlert').removeClass('d-none').text(msg);
            setTimeout(() => {
                $('#successAlert').addClass('d-none');
            }, 3000);
        }
    });
</script>
</body>
</html>
