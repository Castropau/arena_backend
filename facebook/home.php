
<style>
	 /* body {
            background-color: #343a40;
            color: #ffffff; 
        } */
	.avatar-img{
      height: 3em;
      width: 3em !important;
      object-fit: cover;
      object-position: center;
    }
	.text-center {
    text-align: center;
}
 


</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tempusdominus-bootstrap-4/5.1.6/css/tempusdominus-bootstrap-4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.4.0/css/responsive.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.7.1/css/buttons.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0/css/select2.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2-bootstrap4-theme/1.0.0/select2-bootstrap4.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/icheck-bootstrap/3.0.1/icheck-bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqvmap/1.5.1/jqvmap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.10.2/dropzone.min.css">
<!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/css/adminlte.min.css"> -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/overlayscrollbars/1.14.1/css/OverlayScrollbars.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/daterangepicker/3.1.1/daterangepicker.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-bs4.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.7.2/sweetalert2.min.css">

<div class="container">
  <div class="row justify-content-center">
    <div class="col-lg-6 col-md-8 col-sm-12 col-xs-12" style="margin-top: 20px">
      <?php 

	  require '../classes/SystemSettings.php';
       $qry = $conn->query("SELECT p.*, concat(u.firstname, ' ', coalesce(concat(u.middlename,' '),''),u.lastname) as `name`, u.image, 
	   COALESCE((SELECT count(member_id) FROM `like_list` where post_id = p.id),0) as `likes`, 
	   COALESCE((SELECT count(member_id) FROM `comment_list` where post_id = p.id),0) as `comments` 
	   FROM
	    post_list p 
	   inner join
	    `users` u 
	   on
	    p.member_id = u.id
		where
		date(p.date_created) = curdate() 
	   order by
	    unix_timestamp(p.date_updated) desc");
       while($row = $qry->fetch_assoc()):
			  $qry_like = $conn->query("SELECT post_id FROM `like_list` where post_id = '{$row['id']}' and member_id = '{$_settings->userdata('id')}'")->num_rows > 0;
			  
      ?>
      <div class="card rounded-0 shadow">
        <div class="card-body bg-dark">
          <div class="container-fluid">
            <div class="d-flex w-100 align-items-center">
              <div class="col-auto">
			  <img style="margin-right: 15px;" src="<?= '../uploads/' . $row['image'] ?>" alt="" class="avatar-img img-thumbnail rounded-circle p-0">

              </div>
              <div class="col-auto flex-shrink-1 flex-grow-1">
                <div style="line-height:1em">
                <div class="font-weight-bolder text-white"><?= $row['name'] ?></div>
                <div class="text-meted text-white"><small>Posted <i class="far fa-calendar"></i> <?=  date("M d, Y h:i A", strtotime($row['date_created'])) ?></small></div>
                </div>
              </div>
            </div>
            <!-- <hr> -->
			<br>
            <div>
              <div class="truncate-5 truncated-text text-white"><?= str_replace(["\n\r","\n","\r"], "<br />", $row['caption'])  ?></div>
              <a href="javascript:void(0)" class="seemore d-none">Read More</a>
              <a href="javascript:void(0)" class="seeless d-none">Show Less</a>
            </div>
            <div class="container-fluid" style="height: 30em !important">
              <?php 
              if(isset($row['upload_path']) && is_dir(base_app.$row['upload_path'])):
              $files = array();
              $fopen = scandir(base_app.$row['upload_path']);
              if(count($fopen) > 2):
              ?>
              <?php 
                foreach($fopen as $fname){
                if(in_array($fname,array('.','..')))
                  continue;
                $files[]= validate_image($row['upload_path'].$fname);
                }
              ?>
              <div id="post<?= $row['id'] ?>"  class="carousel slide h-100" data-interval="false">
              <ol class="carousel-indicators">
                  <?php foreach($files as $k => $img): ?>
                    <li data-bs-target="#post<?= $row['id'] ?>" data-bs-slide-to="<?= $k ?>" class=" <?php echo $k == 0? 'active': '' ?>"></li>
                  <?php endforeach; ?>
              </ol>
                <div class="carousel-inner h-100">
                  <?php foreach($files as $k => $img): ?>
                  <div class="carousel-item  h-100 <?php echo $k == 0? 'active': '' ?>">
                    <img class="d-block w-100  h-100" style="object-fit:scale-down" src="<?php echo $img ?>" alt="">
                  </div>
                  <?php endforeach; ?>
                </div>
                <?php if(count($files) >1): ?>
                <a class="carousel-control-prev" href="#post<?= $row['id'] ?>" role="button" data-bs-slide="prev">
                  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Previous</span>
                </a>
                <a class="carousel-control-next" href="#post<?= $row['id'] ?>" role="button" data-bs-slide="next">
                  <span class="carousel-control-next-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Next</span>
                </a>
                <?php endif; ?>
              </div>
              <?php endif; ?>
              <?php endif; ?>
            </div>
            <hr class="mx-n4">
			<div class="d-flex justify-content-between align-items-center text-white">
            <?php if(isset($qry_like) && !! $qry_like): ?>
            <a href="javascript:void(0)" data-like='true' class="text-reset text-decoration-none like_post" data-id="<?= $row['id'] ?>"><i class="fa fa-heart text-danger"></i></a>
            <?php else: ?>
            <a href="javascript:void(0)" data-like='false' class="text-reset text-decoration-none like_post" data-id="<?= $row['id'] ?>"><i class="far fa-heart"></i></a>
            <?php endif; ?>
            <span class="like-count font-style-italic"><?= format_num($row['likes']) ?></span>
            <a href="javascript:void(0)" class="text-reset text-decoration-none post_comments" data-id="<?= $row['id'] ?>"><i class="far fa-comment"></i></a>
			<!-- <a href="javascript:void(0)" class="text-reset text-decoration-none post_comments" data-id="<?= $row['id'] ?>"><i class="far fa-comment"></i></a> -->


            <span class="comment-count font-style-italic"><?= format_num($row['comments']) ?></span>
			<a href="javascript:void(0)" class="text-reset text-decoration-none post_comments" data-id="<?= $row['id'] ?>"><i class="fas fa-share"></i></a>
			<span class="comment-count font-style-italic"><?= format_num($row['comments']) ?></span>
			</div>
            <hr class="mx-n4 mb-3">
			<!--asdasd---->
            <div class="mx-n4">
              <div class="list-group mb-3">
			  <?php 
$comment_qry = $conn->query("SELECT c.*, concat(u.firstname, ' ', coalesce(concat(u.middlename,' '),''),u.lastname) as `name`, u.image as `commenter_avatar` FROM `comment_list` c inner join users u on c.member_id = u.id where c.post_id = '{$row['id']}' ORDER BY c.date_created DESC");
while($crow = $comment_qry->fetch_assoc()):
    $commentTime = new DateTime($crow['date_created']);
    $currentTime = new DateTime();

    $interval = $currentTime->diff($commentTime);

    if ($interval->i < 2) {
        $timeString = 'Just now';
    } else {
        $timeString = '';

        if ($interval->y > 0) {
            $timeString .= $interval->y . ' year' . ($interval->y > 1 ? 's' : '') . ' ';
        }

        if ($interval->m > 0) {
            $timeString .= $interval->m . ' month' . ($interval->m > 1 ? 's' : '') . ' ';
        }

        if ($interval->d > 0) {
            $timeString .= $interval->d . ' day' . ($interval->d > 1 ? 's' : '') . ' ';
        }

        if ($interval->h > 0) {
            $timeString .= $interval->h . ' hour' . ($interval->h > 1 ? 's' : '') . ' ';
        } elseif ($interval->i > 0) {
            $timeString .= $interval->i . ' minute' . ($interval->i > 1 ? 's' : '') . ' ';
        }
        
        $timeString = $timeString ? $timeString . '' : 'just now';
    }
?>
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
  <div id="liveToast" class="toast hide bg-dark" role="alert" aria-live="assertive" aria-atomic="true" data-delay="5000">
    <div class="toast-header">
	<img src="<?= validate_image($crow['commenter_avatar']) ?>"width="30" height="30" class="img-circle elevation-2 me-2" alt="" loading="lazy">
      <strong class="me-auto"><?= $crow['name'] ?></strong>
	  <small><?= $timeString?></small>
      <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close" onclick="hideToast()"></button>
    </div>
    <div class="toast-body">
      <strong>Posted:</strong> <?= str_replace(["\n\r","\n","\r"], "<br />", $row['caption'])  ?>
	  <br>
	  <strong>Commented:</strong> <?= str_replace(["\n", "\r", "\n\r"], '<br/>', $crow['message']) ?>
    </div>
  </div>
</div>
                <div class="list-group-item bg-dark">
    <div class="d-flex w-100">
        <div class="col-auto flex-shrink-1 flex-grow-1">
            <img src="<?= validate_image($crow['commenter_avatar']) ?>" alt="" class="avatar-img img-thumbnail rounded-circle p-0">
            <b class="mr-2"><?= $crow['name'] ?></b>
            <span><?= str_replace(["\n", "\r", "\n\r"], '<br/>', $crow['message']) ?></span>
        </div>
        <?php if($crow['member_id'] == $_settings->userdata('id')): ?>
        <div class="col-auto">
            <div class="dropdown">
                <a class="text-reset text-decoration-none" type="button" id="comment<?= $crow['id'] ?>" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-ellipsis-v"></i>
                </a>
                <div class="dropdown-menu" aria-labelledby="comment<?= $crow['id'] ?>">
                    <a class="dropdown-item delete-comment" data-id="<?= $crow['id'] ?>" href="javascript:void(0)">Delete</a>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
	<div class="font-style-italic" style="margin-left: 50px;"><?= date("M d, Y h:i A", strtotime($crow['date_created'])) ?></div>
</div>
<?php endwhile; ?>
              </div>



			  <!----asdasdasd----->
              <div class="d-flex align-items-center w-100">
                <div class="col-auto flex-shrink-1 flex-grow-1">
                  <textarea rows="2" class="form-control form-control-sm comment-field bg-dark" data-id = '<?= $row['id'] ?>' placeholder="Write your comment here"></textarea>
                </div>
                <div class="col-auto ">
                  <a href="javascript:void(0)" class="text-reset text-decoration-none submit-comment"><i class="fa fa-paper-plane"></i></a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  </div>
</div>

<script>
  var toastTrigger = document.getElementById('liveToastBtn');
  var toastLiveExample = document.getElementById('liveToast');

  if (toastTrigger) {
    toastTrigger.addEventListener('click', function () {
      var toast = new bootstrap.Toast(toastLiveExample);

      toast.show();
    });
  }
  var toast = new bootstrap.Toast(document.getElementById('liveToast'));
  toast.show();
  function hideToast() {
    // Hide the toast
    var toast = new bootstrap.Toast(document.getElementById('liveToast'));
    toast.hide();
}

// Show the toast
var toast = new bootstrap.Toast(document.getElementById('liveToast'));
toast.show();
</script>
<script>
  $(function(){
    $('.delete-comment').click(function(){
			_conf('Are you sure to delete this comment?', 'delete_comment', [$(this).attr('data-id')])
		})
		$('.truncate-5').each(function(){
			var _this = $(this)
			var oh = _this[0].offsetHeight
			var sh = _this[0].scrollHeight
			if(oh < sh){
				_this.siblings('.seemore').removeClass('d-none')
			}
		})
		$('.seemore').click(function(){
			$(this).addClass('d-none')
			$(this).siblings('.seeless').removeClass('d-none')
			$(this).siblings('.truncated-text').removeClass('truncate-5')
		})
		$('.seeless').click(function(){
			$(this).addClass('d-none')
			$(this).siblings('.seemore').removeClass('d-none')
			$(this).siblings('.truncated-text').addClass('truncate-5')
		})
		$('.carousel').each(function(){
			var _this = $(this)
			if(_this.find('.carousel-item:nth-child(1)').hasClass('active')){
				_this.find('.carousel-control-prev').addClass('d-none')
			}else{
				_this.find('.carousel-control-prev').removeClass('d-none')
			}
			if(_this.find('.carousel-item:nth-last-child(1)').hasClass('active')){
				_this.find('.carousel-control-next').addClass('d-none')
			}else{
				_this.find('.carousel-control-next').removeClass('d-none')
			}
		})
		$('.carousel').on('slid.bs.carousel', function () {
			var _this = $(this)
			if(_this.find('.carousel-item:nth-child(1)').hasClass('active')){
				_this.find('.carousel-control-prev').addClass('d-none')
			}else{
				_this.find('.carousel-control-prev').removeClass('d-none')
			}
			if(_this.find('.carousel-item:nth-last-child(1)').hasClass('active')){
				_this.find('.carousel-control-next').addClass('d-none')
			}else{
				_this.find('.carousel-control-next').removeClass('d-none')
			}
			if(_this.find('.carousel-item').length > 2 && !_this.find('.carousel-item:nth-child(1)').hasClass('active') &&  !_this.find('.carousel-item:nth-last-child(1)').hasClass('active')){
				_this.find('.carousel-control-prev').removeClass('d-none')
				_this.find('.carousel-control-next').removeClass('d-none')
			}
		})
		$('.like_post').click(function(){
			var _this = $(this)
			var is_like = ($(this).attr('data-like') == 'true' ? true : false);
			if(!is_like){
				_this.find('i').removeClass('far').addClass('fa text-danger')
				_this.attr('data-like',true)
				var status = 1
			}else{
				_this.find('i').removeClass('fa text-danger').addClass('far')
				_this.attr('data-like',false)
				var status = 0

			}
			update_like(_this.attr('data-id'),status)
		})
		$('.submit-comment').click(function(){
			var post_id = $(this).closest('.d-flex').find('.comment-field').attr('data-id')
			post_comment(post_id)
		})
		$('textarea.comment-field').keypress(function(e){
			if(e.which == 13 && e.shiftKey==false){
				e.preventDefault()
				var post_id = $(this).attr('data-id')
				post_comment(post_id)
			}
		})
  })
  function update_like(post_id, status){
		$.ajax({
			url:"classes/Master.php?f=update_like",
			method:'POST',
			data:{post_id : post_id, status:status},
			dataType:'json',
			error:err=>{
				console.log(err)
				alert_toast("Post Like has failed", 'error')
			},
			success:function(resp){
				if(!resp.status == 'success'){
					alert_toast("Post Like has failed", 'error')
				}else{
					$(".like_post[data-id='"+post_id+"']").siblings('.like-count').text(parseFloat(resp.likes).toLocaleString('en-US'))
				}
			}
		})
	}
	function post_comment(post_id){
		var comment = $('textarea.comment-field[data-id="'+post_id+'"]').val()
		start_loader()
		$.ajax({
			url:_base_url_+"classes/Master.php?f=save_comment",
			method:'POST',
			data:{post_id : post_id, comment:comment},
			dataType:'json',
			error:err=>{
				console.log(err)
				alert_toast("Saving Comment Failed", 'error')
				end_loader()
			},
			success:function(resp){
				if(!resp.status == 'success'){
					alert_toast("Saving Comment Failed", 'error')
				}else{
					$(".post_comments[data-id='"+post_id+"']").siblings('.comment-count').text(parseFloat(resp.comments).toLocaleString('en-US'))
					$('textarea.comment-field[data-id="'+post_id+'"]').val('')
					location.reload()
				}
				end_loader()
			}
		})
	}
  function delete_post($id){
		start_loader();
		$.ajax({
			url:_base_url_+"classes/Master.php?f=delete_post",
			method:"POST",
			data:{id: $id},
			dataType:"json",
			error:err=>{
				console.log(err)
				alert_toast("An error occured.",'error');
				end_loader();
			},
			success:function(resp){
				if(typeof resp== 'object' && resp.status == 'success'){
					location.replace("./?page=posts");
				}else{
					alert_toast("An error occured.",'error');
					end_loader();
				}
			}
		})
	}
	function delete_comment($id){
		start_loader();
		$.ajax({
			url:_base_url_+"classes/Master.php?f=delete_comment",
			method:"POST",
			data:{id: $id},
			dataType:"json",
			error:err=>{
				console.log(err)
				alert_toast("An error occured.",'error');
				end_loader();
			},
			success:function(resp){
				if(typeof resp== 'object' && resp.status == 'success'){
					location.reload()
				}else{
					alert_toast("An error occured.",'error');
					end_loader();
				}
			}
		})
	}
</script>