
<?php include '../name.php'; ?>
<div class="modal fade" id="uploadModal" tabindex="-1" role="dialog" aria-labelledby="uploadModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content bg-dark text-light rounded-4 shadow-lg">
    <div class="modal-header border-0 pb-0 d-flex align-items-center justify-content-between">
        <h5  class="modal-title title mx-auto" id="uploadModalLabel">Create a New Post</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body pt-0">
        <form id="post-form" method="POST" enctype="multipart/form-data">
          <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">

          <div class="mb-3">
            <label for="caption" class="form-label">What's on your mind <?php include '../name.php';echo htmlspecialchars($name); ?>?</label>
            <textarea rows="4" class="form-control bg-secondary text-light border-0 rounded-3" id="caption" name="caption" placeholder="Write something here..." required="required"><?= isset($caption) ? htmlspecialchars($caption) : '' ?></textarea>
          </div>

          <div id="upload-images" class="mt-4">
            <h6 class="font-weight-bold text-info" id="upload-text">Add Photos</h6>
            <div id="preview-container" class="w-100 d-flex flex-wrap mb-3"></div>
            <input type="file" id="select-upload" name="img[]" class="btn btn-outline-info rounded-3" accept="image/*" multiple>
            <div class="mt-2">
              <button type="button" id="add-more-images" class="btn btn-outline-secondary rounded-3" style="display: none;">Add More Images</button>
              <button type="button" id="show-more-images" class="btn btn-outline-info rounded-3" style="display: none;">Show More Images</button>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer border-0 pt-2">
        <button type="submit" form="post-form" class="btn btn-primary rounded-3">Post</button>
      </div>
    </div>
  </div>
</div>

<!-- Styles (Optional) -->
<style>
    .modal-header h5{
        font-family: 'Roboto', sans-serif;
    }
    .modal-header {
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
}
.modal-title {
  margin: 0;
  
}

.btn-close {
  position: absolute;
  right: 20px; /* Adjust spacing from the right as needed */
  top: 80%;
  transform: translateY(-50%);
}
  .modal-content {
    background: #1c1c1c; /* Dark background for modal */
    color: #e0e0e0; /* Light text color */
  }
  .btn-outline-info, .btn-outline-secondary {
    border-color: #1f78d1; /* Light blue border */
  }
  .btn-outline-info {
    color: #1f78d1; /* Light blue text */
  }
  .btn-outline-secondary {
    color: #6c757d; /* Grey text */
  }
  .btn-primary {
    background-color: #1f78d1; /* Facebook blue */
    border-color: #1f78d1; /* Facebook blue border */
  }
</style>






<script>
  let allFiles = [];
const MAX_VISIBLE_IMAGES = 17;
const MAX_FILES = 20; // Max number of files allowed

// Function to update previews and handle file input
function updatePreviews() {
    const previewContainer = document.getElementById('preview-container');
    const uploadButton = document.getElementById('select-upload');
    const addMoreButton = document.getElementById('add-more-images');

    // Clear previous previews
    previewContainer.innerHTML = '';

    // Determine how many images to show directly and how many to summarize
    const visibleFiles = allFiles.slice(-MAX_VISIBLE_IMAGES);
    const additionalFilesCount = allFiles.length > MAX_VISIBLE_IMAGES ? allFiles.length - MAX_VISIBLE_IMAGES : 0;
    const additionalFiles = allFiles.slice(0, allFiles.length - MAX_VISIBLE_IMAGES);

    // Show recent images
    visibleFiles.forEach(file => {
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();

            reader.onload = function(e) {
                // Create a container for each image
                const imgContainer = document.createElement('div');
                imgContainer.classList.add('img-container');

                // Create a new image element
                const imgElement = document.createElement('img');
                imgElement.src = e.target.result;
                imgElement.style.width = '100px'; // Adjust size as needed
                imgElement.style.height = '100px'; // Adjust size as needed
                imgElement.style.objectFit = 'cover';

                // Create a remove button
                const removeButton = document.createElement('button');
                removeButton.textContent = 'X';
                removeButton.classList.add('remove-button');

                // Append elements to the container
                imgContainer.appendChild(imgElement);
                imgContainer.appendChild(removeButton);
                previewContainer.appendChild(imgContainer);

                // Add remove functionality
                removeButton.addEventListener('click', function() {
                    imgContainer.remove();
                    // Remove file from the list
                    allFiles = allFiles.filter(f => f !== file);

                    // Update previews after removing an image
                    updatePreviews();
                    // Update the file input to match the remaining files
                    updateFileInput();
                });
            };

            reader.readAsDataURL(file);
        }
    });

    // Show the "+X more images" text if there are additional images
    if (additionalFilesCount > 0) {
        const moreImagesContainer = document.createElement('div');
        moreImagesContainer.classList.add('more-images-container');

        // Set the background image to the first additional file
        if (additionalFiles.length > 0 && additionalFiles[0] && additionalFiles[0].type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                moreImagesContainer.style.backgroundImage = `url(${e.target.result})`;
            };
            reader.readAsDataURL(additionalFiles[0]);
        }

        const moreImagesText = document.createElement('span');
        moreImagesText.textContent = `+${additionalFilesCount} more image${additionalFilesCount > 1 ? 's' : ''}`;
        moreImagesText.style.color = 'white';
        moreImagesText.style.fontSize = '14px';
        moreImagesText.style.position = 'absolute';
        moreImagesText.style.bottom = '5px';
        moreImagesText.style.left = '50%';
        moreImagesText.style.transform = 'translateX(-50%)';

        moreImagesContainer.appendChild(moreImagesText);
        previewContainer.appendChild(moreImagesContainer);
    }

    // Show the "Add More Images" button and hide the upload button if any files are selected
    if (allFiles.length > 0) {
        uploadButton.style.display = 'none';
        addMoreButton.style.display = 'block';
    } else {
        uploadButton.style.display = 'block';
        addMoreButton.style.display = 'none';
        // Reset the file input
        uploadButton.value = '';
    }

    // Ensure the file input reflects the files in the preview
    updateFileInput();
}

// Update the file input with the remaining files
function updateFileInput() {
    const uploadButton = document.getElementById('select-upload');
    const dataTransfer = new DataTransfer();

    // Add only the files that are currently in the preview to the file input
    allFiles.forEach(file => {
        if (file && file.type.startsWith('image/')) {
            dataTransfer.items.add(file);
        }
    });

    uploadButton.files = dataTransfer.files;
}

// Handle file input change
document.getElementById('select-upload').addEventListener('change', function(event) {
    const files = Array.from(event.target.files);

    // Check if the number of files exceeds the limit
    if (allFiles.length + files.length > MAX_FILES) {
        Swal.fire({
            icon: 'warning',
            title: 'Too Many Files',
            text: `You can only upload up to ${MAX_FILES} images.`,
            confirmButtonText: 'OK'
        }).then(() => {
            // Reset the file input and clear allFiles
            event.target.value = '';
            allFiles = allFiles.slice(0, MAX_FILES);
            updatePreviews();
        });
        return;
    }

    // Append new files to the existing list
    allFiles = allFiles.concat(files);

    // Update previews with all files
    updatePreviews();
});

// Handle the "Add More Images" button click
document.getElementById('add-more-images').addEventListener('click', function() {
    document.getElementById('select-upload').click();
});

// Form submission event listener
document.getElementById('post-form').addEventListener('submit', function(event) {
    event.preventDefault(); // Prevent the default form submission

    // Check if the number of files exceeds the limit
    if (allFiles.length > MAX_FILES) {
        Swal.fire({
            icon: 'warning',
            title: 'Too Many Files',
            text: `You can only upload up to ${MAX_FILES} images.`,
            confirmButtonText: 'OK'
        });
        return;
    }

    // Update the file input to match the files currently shown in the preview
    updateFileInput();

    // Create a new FormData object
    const formData = new FormData(event.target);

  // Create a new XMLHttpRequest object
  const xhr = new XMLHttpRequest();
  xhr.open('POST', event.target.action, true);

  // Set up a callback function to handle the response
  xhr.onload = function () {
    if (xhr.status === 200) {
      const response = JSON.parse(xhr.responseText);
      console.log(response);
      // Handle the response from the PHP script
    } else {
      console.error('An error occurred:', xhr.statusText);
    }
  };

  xhr.send(formData);
});














</script>
<style>
    
    /* Animation for the modal when clicked outside */
.modal-shake {
  animation: shake 0.5s;
}

@keyframes shake {
  0% { transform: translateX(0); }
  25% { transform: translateX(-10px); }
  50% { transform: translateX(10px); }
  75% { transform: translateX(-10px); }
  100% { transform: translateX(0); }
}
#upload-images{
		height:40em;
		width:100%;
		display:flex;
		flex-direction:column;
		align-items:center;
		justify-content:center;
		border: 2px all gray;
		position: running;
	}
    /* Esports Modal Styles */
.modal-content {
  background: #121212; /* Dark background for the esports theme */
  border: 1px solid #444; /* Slight border for definition */
}

.modal-header {
  border-bottom: 1px solid #333; /* Darker separator */
}

.modal-title {
  font-family: 'Press Start 2P', cursive; /* Retro gaming font for added effect */
  color: #e3e3e3; /* Light text color */
}

.btn-close-white {
  filter: invert(1); /* Invert color for better visibility */
}

.form-control {
  background: #1e1e1e; /* Darker input background */
  color: #e3e3e3; /* Light text color */
  border: 1px solid #333; /* Darker border for inputs */
}

.btn-outline-info {
  border-color: #1e90ff; /* Light blue border */
  color: #1e90ff; /* Light blue text */
}

.btn-outline-info:hover {
  background-color: #1e90ff; /* Light blue background on hover */
  color: #fff; /* White text on hover */
}

.btn-outline-success {
  border-color: #1e90ff; /* Lime green border */
  color: #1e90ff; /* Lime green text */
}

.btn-outline-success:hover {
  background-color: #1e90ff; /* Lime green background on hover */
  color: #1e90ff; /* White text on hover */
}

#upload-text {
  font-family: 'Press Start 2P', cursive; /* Retro gaming font */
  color: #1e90ff; /* Light blue text */
}

#preview-container img {
  border: 2px solid #1e90ff; /* Light blue border around images */
  border-radius: 5px; /* Rounded corners for images */
}
.img-container {
            position: relative;
            margin: 5px;
            display: inline-block;
        }
        .remove-button {
            position: absolute;
            top: 5px;
            right: 5px;
            background: rgba(0, 0, 0, 0.5);
            color: white;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .more-images-container {
            position: relative;
            margin: 5px;
            width: 100px;
            height: 100px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #283a57;
            border: 1px solid #ddd;
            background-size: cover;
            background-position: center;
            color: white;
            font-size: 14px;
        }
      
body {
    background-color: #121212; /* Dark background for the whole page */
    color: #ffffff; /* Default text color */
    font-family: 'Roboto', sans-serif; /* Default font */
}


</style>
<!-- SweetAlert2 CSS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    $('#post-form').on('submit', function(e) {
    e.preventDefault(); // Prevent default form submission

    $.ajax({
        url: '../save_post.php', // PHP script URL
        type: 'POST',
        data: new FormData(this), // FormData object including files
        cache: false,
        contentType: false,
        processData: false,
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: response.msg,
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#4281f5', // Esports-themed green
                    background: '#1c1c1c', // Dark background
                    color: '#ffffff', // White text
                    iconColor: '#2c487a', // Match icon color with button
                    customClass: {
                        title: 'swal-title',
                        text: 'swal-text',
                        confirmButton: 'swal-confirm-button'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = './'; // Redirect on button click
                    }
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Failed!',
                    text: response.msg || 'An unexpected error occurred.',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#dc3545', // Esports-themed red for errors
                    background: '#1c1c1c', // Dark background
                    color: '#ffffff', // White text
                    iconColor: '#dc3545', // Match icon color with button
                    customClass: {
                        title: 'swal-title',
                        text: 'swal-text',
                        confirmButton: 'swal-confirm-button'
                    }
                });
            }
        },
        error: function(xhr, status, error) {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'An unexpected error occurred.',
                confirmButtonText: 'OK',
                confirmButtonColor: '#dc3545', // Esports-themed red for errors
                background: '#1c1c1c', // Dark background
                color: '#ffffff', // White text
                iconColor: '#dc3545', // Match icon color with button
                customClass: {
                    title: 'swal-title',
                    text: 'swal-text',
                    confirmButton: 'swal-confirm-button'
                }
            });
        }
    });
});











    $('#uni_modal').on('shown.bs.modal', function(){
			// DropzoneJS Demo Code Start
			Dropzone.autoDiscover = false

			// Get the template HTML and remove it from the doumenthe template HTML and remove it from the doument
			var previewNode = document.querySelector("#template")
			previewNode.id = ""
			var previewTemplate = previewNode.parentNode.innerHTML
			previewNode.parentNode.removeChild(previewNode)

			var myDropzone = new Dropzone(document.querySelector('#upload-images'), { // Make the whole body a dropzone
			url: "/target-url", // Set the url
			thumbnailWidth: 80,
			thumbnailHeight: 80,
			parallelUploads: 20,
			previewTemplate: previewTemplate,
			autoQueue: false, // Make sure the files aren't queued until manually added
			previewsContainer: "#holder", // Define the container to display the previews
			clickable: "#select-upload" // Define the element that should be used as click trigger to select files.
			})

			myDropzone.on("addedfile", function(file) {
			// Hookup the start button
			var input = document.createElement('input')
			input.setAttribute('type','file')
			input.setAttribute('name',"img[]")
			input.classList.add("d-none");
			// input.files = file
			var data = new DataTransfer();
			data.items.add(file)
			input.files = data.files
			$(file.previewElement).append($(input))
			file.previewElement.querySelector(".cancel").onclick = function() { 
				if($('#holder .dz-image-preview').length <=0){
					$('#upload-text').removeClass('d-none')
					$('#select-upload').removeClass('d-none')
				}
			 }
			$('#upload-text').addClass('d-none')
			$('#select-upload').addClass('d-none')
			})

			// Update the total progress bar
			myDropzone.on("totaluploadprogress", function(progress) {
			document.querySelector("#total-progress .progress-bar").style.width = progress + "%"
			})

			myDropzone.on("sending", function(file) {
			// Show the total progress bar when upload starts
			document.querySelector("#total-progress").style.opacity = "1"
			// And disable the start button
			file.previewElement.querySelector(".start").setAttribute("disabled", "disabled")
			})

			// Hide the total progress bar when nothing's uploading anymore
			myDropzone.on("queuecomplete", function(progress) {
			document.querySelector("#total-progress").style.opacity = "0"
			})
		})
    })

	
</script>