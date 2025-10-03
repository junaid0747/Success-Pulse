<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Place the first <script> tag in your HTML's <head> -->
    <script src="https://cdn.tiny.cloud/1/0ec2smezupyskg1tixrmbagf9wvf11498wruijzxoowcpgpr/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>

    <!-- Place the following <script> and <textarea> tags your HTML's <body> -->
    <script>
      tinymce.init({
        selector: 'textarea',
        plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount',
        toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat',
      });
    </script>

<script>
    function confirmDelete(event, routeTemplate, serviceId) {
        event.preventDefault(); // Prevent default action

        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                // Proceed with deletion
                const deleteUrl = `${routeTemplate}/${serviceId}`;
                fetch(deleteUrl, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json',
                        },
                    })
                    .then(response => {
                        if (response.ok) {
                            Swal.fire(
                                'Deleted!',
                                'Your service has been deleted.',
                                'success'
                            ).then(() => {
                                // Reload the page or update UI dynamically
                                location.reload();
                            });
                        } else {
                            Swal.fire(
                                'Error!',
                                'Failed to delete the service.',
                                'error'
                            );
                        }
                    })
                    .catch(error => {
                        Swal.fire(
                            'Error!',
                            'An error occurred while deleting the service.',
                            'error'
                        );
                        console.error('Error:', error);
                    });
            }
        });
    }
</script>

{{-- upload image --}}
<script>
    // Function to preview the selected image
    function previewImage(event, previewElementId) {
        const file = event.target.files[0];
        const reader = new FileReader();

        reader.onload = function(e) {
            const imgElement = document.getElementById(previewElementId).querySelector('img');
            if (imgElement) {
                imgElement.src = e.target.result; // Update image source
            } else {
                // Create a new image element if not already present
                const newImg = document.createElement('img');
                newImg.src = e.target.result;
                newImg.classList.add('mt-2', 'w-32', 'h-auto', 'rounded');
                document.getElementById(previewElementId).appendChild(newImg);
            }
        }

        if (file) {
            reader.readAsDataURL(file); // Read the file as a data URL
        }
    }
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
    toastr.options = {
        "closeButton": true,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "timeOut": "3000"
    };

    @if (session('success'))
        toastr.success("{{ session('success') }}");
    @endif
</script>

@include('layout.partials.custom_scripts')


