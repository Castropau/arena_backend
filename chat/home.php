<link rel="shortcut icon" href="favicon.ico" type="image/svg+xml">
<div class="h-100 d-flex flex-column">
    <div class="col-12">
    </div>
    <div class="col-12 flex-grow-1">
        <div class="row h-100">
            <div class="col-md-4 h-100 d-flex flex-column">
           
                <div class="col-auto position-relative" id="search-area">
                    <div class="form-group">
                        <div class="input-group">
                            <input type="search" id="search" class="form-control rounded-3 bg-dark text-white" autocomplete="off" placeholder="Player name">
                            <button type="button" class="btn bg-transparent" style="margin-left: -40px; z-index: 100;" onclick="$('#search').val('').trigger('focus')">
                            <i class="fa fa-times"></i>
                            </button>
                        </div>
                        <div class="w-100 position-absolute bg-light d-none rounded-0  shadow border border-dark" id="search-suggest">
                            <div class="list-group rounded-0" id="list-search-items">
                                
                            </div>
                            <div class="text-center  d-none" id="search-loader">
                                <div class="spinner-border spinner-border-sm" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                            <div class="text-center d-none bg-dark" id="search-no-data">
                                No available
                            </div>
                       
                    </div>
                </div>
            </div>
                <div class="card shadow-lg rounded-3 flex-grow-1 bg-dark text-light">
                    <!-- <div class="card-header rounded-0 py-1 w-100 d-flex justify-content-center align-items-center">
                        <h3 class="card-title">
                            Conversation List
                        </h3>
                    </div> -->
                    <div class="card-body rounded-0 overflow-auto">
                    <div class="list-group list-group-flush gap-3 user-name" id="convo_list">
                    <?php 
                        if(isset($_GET['eid'])){
                            $conn->query("UPDATE `messages` SET status = 1 WHERE to_user = '{$_SESSION['id']}' AND md5(`from_user`) = '{$_GET['eid']}' ");
                        }

                        $convo_qry = $conn->query("SELECT *, CONCAT(firstname,' ',lastname) AS name FROM users WHERE id IN (SELECT to_user FROM messages WHERE from_user = '{$_SESSION['id']}') OR id IN (SELECT from_user FROM messages WHERE to_user = '{$_SESSION['id']}')");

                        $convo_list_arr = array();

                        while($row = $convo_qry->fetch_assoc()) {
                            $last_message_qry = $conn->query("SELECT * FROM messages WHERE (from_user = '{$_SESSION['id']}' AND to_user = '{$row['id']}') OR (to_user = '{$_SESSION['id']}' AND from_user = '{$row['id']}') ORDER BY unix_timestamp(`date_created`) DESC LIMIT 1");
                            $last_message_qry = $last_message_qry->num_rows > 0 ? $last_message_qry->fetch_array() : array();

                            $row['last_message_id'] = isset($last_message_qry['from_user']) ? $last_message_qry['from_user'] : '';
                            $row['last_message'] = isset($last_message_qry['message']) ? ($last_message_qry['delete_flag'] == 1 ? 'This message has been deleted' : $last_message_qry['message']) : '';
                            $row['last_message_created'] = isset($last_message_qry['message']) ? $last_message_qry['date_created'] : '';

                            $un_read = $conn->query("SELECT * FROM messages WHERE to_user = '{$_SESSION['id']}' AND from_user = '{$row['id']}' AND status = '0'")->num_rows;
                            $row['un_read'] = $un_read > 0 ? $un_read : '';

                            $convo_list_arr[strtotime($row['last_message_created'])] = $row;
                        }

                        $conn->query("UPDATE messages SET popped = 1 WHERE to_user = '{$_SESSION['id']}' ");
                        krsort($convo_list_arr);
                        // print_r($convo_list_arr);exit();
                        foreach ($convo_list_arr as $row): ?>
                            <a href="./?eid=<?php echo md5($row['id']); ?>" class="list-group-item list-group-item-action list-item rounded-0 convo_with bg-secondary text-light border-0" data-id='<?php echo $row['id']; ?>'>
                                <div class="w-100 d-flex position-relative">
                                    <div class="col-2 px-1 position-relative">
    <img src='<?php echo htmlspecialchars(is_file("../uploads/".$row['image']."/".$row['id'].".png") ? "../uploads/".$row['image']."/".$row['id'].".png?v=".(!is_null($row['date_updated']) ? strtotime($row['date_updated']) : strtotime($row['date_created'])) : "../uploads/".$row['image']); ?>' 
         class='user-search-avatar rounded-circle bg-light border border-dark' alt=''>
    <span class="rounded-circle notif-count badge bg-danger"><?php echo htmlspecialchars($row['un_read']); ?></span>
    <?php if (isset($row['status']) && $row['status'] === 'Online'): ?>
        <div class="online-indicator"></div>
    <?php endif; ?>
</div>

                                    <div class="col-10 lh-1 user-name">
                                        <div class='text-truncate' title="<?php echo $row['name'] . ' ' . $row['email']; ?>">
                                        <b class="user-name">
                                    <?php echo htmlspecialchars($row['name']); ?>
                               <?php if (isset($row['verify']) && $row['verify'] === 'Verified'): ?>
                              <iconify-icon style="color: #33ccff;" icon="heroicons-solid:badge-check"></iconify-icon>
                             <?php endif; ?>
                                              </b>

                                                <span class="text-muted search-user-email">(<?php echo $row['users_id']; ?>)</span>
                                            </b>
                                        </div>
                                        <div class="text-muted search-user-email text-truncate last-message-field mt-2" title="<?php echo $row['last_message']; ?>">
                                            <span class="last-message" id="lastMessage_<?php echo $row['id']; ?>">
                                                <?php echo ($row['last_message_id'] == $_SESSION['id'] ? 'You: ' : '') . $row['last_message']; ?>
                                            </span>
                                        </div>
                                        
                                    </div>
                                </div>
                            </a>
                    <?php endforeach; ?>

                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 h-100" id="right-panel">
                <?php 
                $tmp_messages_arr = array();
                $messages_arr = array();
                $messages_ids = array();
                $convo_with = null;
                $message_offset= 0;
                $message_limit = 25;
                $eid = isset($_GET['eid']) ? $_GET['eid'] :'-1';
                $qry = $conn->query("SELECT *,CONCAT(firstname,' ',middlename,' ',lastname) as fullname, statuss, verify FROM  `users` where md5(id) = '{$eid}' ");
                if($qry->num_rows > 0):
                    foreach($qry->fetch_array() as $k => $v){
                        $user_to[$k] = $v;
                    }
                $status = ['statuss'];
                $verify = ['verify'];
                $convo_with = $user_to['id'];
                $messages = $conn->query("SELECT * FROM `messages` where (from_user = '{$_SESSION['id']}' and to_user = '{$user_to['id']}') OR (to_user = '{$_SESSION['id']}' and from_user = '{$user_to['id']}') order by unix_timestamp(date_created) desc limit {$message_limit} offset {$message_offset}");
                while($row=$messages->fetch_assoc()){
                    // foreach($row as $k=>$v){
                    //     $row[$k] = $conn->real_escape_string($v);
                    // }

                    $tmp_messages_arr[] = $row;
                    $messages_ids[] = $row['id'];
                }
                $user_to_avatar = is_file('../uploads/'.$user_to['image']) ? '../uploads/'.$user_to['image'].'?v='.(!is_null($user_to['date_updated']) ? strtotime($user_to['date_updated']) : strtotime($user_to['date_created'])) : '../uploads/logopic.jpg';
                $user_to_name = $user_to['firstname'].' '.$user_to['lastname'];
                krsort($tmp_messages_arr);
                foreach($tmp_messages_arr as $values){
                    $messages_arr[]=$values;
                }
                ?>
                <div class="card h-100 shadow-lg rounded-3 esports-card">
                    <div class="card-header d-flex w-100 align-items-center">
                    <div class="position-absolute end-0 top-0 p-1">
                    <a href="./" class="text-decoration-none text-white" title="Close Conversation" style="font-size: 1.5rem; margin-right: 10px;">
                <i class="fa fa-times"></i>
            </a>
        </div>
                    <div class="col-auto px-1 position-relative">
    <img src="<?php echo htmlspecialchars($user_to_avatar); ?>" class="rounded-circle border border-dark view-avatar" alt="">
    <?php if (isset($user_to['statuss']) && $user_to['statuss'] === 'Online'): ?>
        <div class="online-indicatorr"></div>
    <?php endif; ?>
</div>

                        <div class="col-auto flex-grow-1 lh-1">
                        <div>
    <b class="user-name text-white"><?php echo htmlspecialchars($user_to['fullname']); ?></b>
    <?php if (isset($user_to['verify']) && $user_to['verify'] === 'Verified'): ?>
        <iconify-icon style="color: #33ccff;" icon="heroicons-solid:badge-check"></iconify-icon>
    <?php endif; ?>
</div>

                            <span class="text-white search-user-email"><?php echo $user_to['users_id'] ?></span>
                        </div>
                        <div class="col-auto d-flex align-items-center" style="margin-right: 25px;">
    <!-- Call Icon -->
    <a href="tel:" class="text-decoration-none text-white me-3" title="Call" style="font-size: 1.5rem;">
        <i class="fa fa-phone-alt"></i>
    </a>
    <!-- Video Call Icon -->
    <a href="javascript:void(0);" class="text-decoration-none text-white me-3" title="Video Call" style="font-size: 1.5rem;">
        <i class="fa fa-video"></i>
    </a>
    <!-- Profile View Icon -->
    <a href="./?page=profile&user=<?php echo $_GET['eid'] ?>" class="text-decoration-none text-white" title="View Profile" style="font-size: 1.5rem;">
        <i class="fa fa-user-circle"></i>
    </a>
</div>

                    </div>
                    
                    <div class="position-relative col-auto" id="prev-loader-holder">
                        <div class="position-absolute d-none" id="prev-loader">
                            <div class="d-flex justify-content-center">
                                <div class="spinner-grow spinner-grow-sm" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex flex-column h-100 w-100 esports-theme">
                        <div class="col-auto flex-grow-1 px-1 py-1" id="">
                            <div id="convo-field">
                                <div class="" id="convo-box">
                                    
                                </div>
                                <div class="d-none" id="end-prev-data">
                                    <center><small class='text-muted'>You've reach the top messages.</small></center>
                                </div>
                            </div>
                        </div>
                    <div class="position-relative col-auto" id="scroll-bottom-holder">
                        <div class="position-absolute d-none" id="scroll-bottom">
                            <a href="javascript:void(0)" class="bg-info bg-gradient text-center text-decoration-none text-light">New Unread Message <i class="fa fa-angle-down"></i></a>
                        </div>
                    </div>
                        <div class="col-auto border-top px-1 py-1 message-box" id="message-form-holder">
                            <form action="" id="message-form">
                                <input type="hidden" name="user_to" value='<?php echo $user_to['id'] ?>'>
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                    </div>
                                    <div class="col-auto flex-grow-1 mx-0">
    <textarea name="message" autofocus id="message" rows="3" class="form-control esports-textarea"></textarea>
</div>

                                    <div class="col-auto">
                                        <button type="submit" class="btn btn-primary">Send</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                    <div class="card h-100 shadow-lg rounded-0 bg-dark text-light border-0">
    <div class="d-flex flex-column h-100 w-100 align-items-center justify-content-center py-5">
        <div class="text-primary" style="font-size: 7rem;">
        <span class="fa fa-comment-dots text-primary"></span> <!-- Updated icon -->
        </div>
        <!-- <div class="mt-3 text-light fs-5">Start your Conversation Now</div> -->
    </div>
</div>

                <?php endif; ?>
            </div>
            <?php
// require '../database/connect.php';
// $sql = "SELECT * FROM users 
// ORDER BY 
//     CASE WHEN statuss = 'Online' THEN 1 ELSE 0 END DESC, 
//     lastname ASC, 
//     firstname ASC;


// ";
// $result = $conn->query($sql);

?>
<div class="col-md-2 h-100">
    <div class="col-auto position-relative" id="search-area">
    <div class="form-group">
                <div class="scrollable-list" id="user-list">
               <?php
require '../database/connect.php';

$sessionId = $_SESSION['id'];
if (isset($_GET['eid'])) {
    $eid = $_GET['eid'];
    $stmt = $conn->prepare("UPDATE messages SET status = 1 WHERE to_user = ? AND MD5(from_user) = ?");
    $stmt->bind_param('is', $sessionId, $eid);
    $stmt->execute();
    $stmt->close();
}
$user_query = "
    SELECT id, CONCAT(firstname, ' ', lastname) AS name, image, date_updated, email, statuss AS user_status
    FROM users
    WHERE id != ?
    ORDER BY 
        CASE WHEN statuss = 'Online' THEN 1 ELSE 0 END DESC, 
        lastname ASC, 
        firstname ASC
";

$stmt = $conn->prepare($user_query);
$stmt->bind_param('i', $sessionId);
$stmt->execute();
$user_result = $stmt->get_result();
$users = [];
while ($row = $user_result->fetch_assoc()) {
    $users[$row['id']] = $row;
}
$convo_query = "
    SELECT 
        LEAST(from_user, to_user) AS user1, 
        GREATEST(from_user, to_user) AS user2,
        MAX(date_created) AS last_message_created,
        MAX(message) AS last_message,
        COUNT(CASE WHEN status = '0' AND to_user = ? THEN 1 END) AS un_read
    FROM messages
    WHERE from_user = ? OR to_user = ?
    GROUP BY user1, user2
";

$stmt = $conn->prepare($convo_query);
$stmt->bind_param('iii', $sessionId, $sessionId, $sessionId);
$stmt->execute();
$convo_result = $stmt->get_result();

while ($row = $convo_result->fetch_assoc()) {
    $user_id = $row['user1'] === $sessionId ? $row['user2'] : $row['user1'];
    
    if (isset($users[$user_id])) {
        $users[$user_id]['last_message'] = $row['last_message'];
        $users[$user_id]['last_message_created'] = $row['last_message_created'];
        $users[$user_id]['un_read'] = $row['un_read'];
    }
}
$stmt = $conn->prepare("UPDATE messages SET popped = 1 WHERE to_user = ?");
$stmt->bind_param('i', $sessionId);
$stmt->execute();
$stmt->close();
?>

<div class="user-card d-flex align-items-center">
    <div class="list-group list-group-flush" id="convo_list">
        <?php foreach ($users as $row): ?>
            <a href="./?eid=<?php echo md5($row['id']); ?>" 
               class="user-card list-group-item list-group-item-action d-flex align-items-center rounded-3 bg-dark" 
               data-id="<?php echo $row['id']; ?>">
                
                <div class="user-cards-avatar position-relative">
                    <?php
                    $imagePath = "../uploads/{$row['image']}";
                    $defaultImagePath = "../uploads/default-avatar.png";
                    $imageUrl = is_file($imagePath) ? $imagePath : $defaultImagePath;
                    ?>
                    <img src="<?php echo $imageUrl; ?>" 
                         class="user-search-avatar rounded-circle border border-primary" 
                         alt="User Avatar">
                    <div class="online-indicators position-absolute" id="status-<?php echo $row['id']; ?>" 
                         style="background-color: <?php echo $row['user_status'] === 'Online' ? 'green' : 'red'; ?>;">
                    </div>
                </div>
                
                <div class="user-card-details ms-3">
                    <h5 class="user-name mb-0"><?php echo ($row['name']); ?></h5>
                    <?php if (isset($row['verify']) && $row['verify'] === 'Verified'): ?>
                        <iconify-icon style="color: #00bfff;" icon="heroicons-solid:badge-check"></iconify-icon>
                    <?php endif; ?>
                    <p class="user-since text-muted mb-0">Email: <?php echo ($row['email']); ?></p>
                </div>
                
            </a>
        <?php endforeach; ?>
    </div>
</div>


<script>
document.addEventListener("DOMContentLoaded", function() {
    function fetchUserStatus() {
        fetch('team_list.php')
            .then(response => response.json())
            .then(users => {
                for (const [id, user] of Object.entries(users)) {
                    const statusElement = document.getElementById(`status-${id}`);
                    if (statusElement) {
                        statusElement.style.backgroundColor = user.user_status === 'Online' ? 'green' : 'red';
                    }
                }
            })
            .catch(error => console.error('Error fetching user status:', error));
    }

    // Fetch user status every 5 seconds
    setInterval(fetchUserStatus, 5000);

    // Initial fetch
    fetchUserStatus();
});
</script>





                    
                    
                </div>
            </div>
            <!-- <script>
        function fetchUsers() {
            $.ajax({
                url: 'team_list.php',
                method: 'GET',
                dataType: 'json',
                success: function(users) {
                    var userList = $('#user-list');
                    userList.empty();

                    if (users.length > 0) {
                        users.forEach(function(user) {
                            var imagePath = '../uploads/' + user.image;
                            var isOnline = (user.statuss === 'Online');
                            var onlineDot = isOnline ? '<span class="online-dot"></span>' : '';

                             userList.append(
                        '<div class="user-card d-flex align-items-center" data-id="' + user.id + '">' +
                        '    <div class="user-cards-avatar me-3 position-relative">' +
                        '        <img src="' + imagePath + '" class="user-avatar rounded-circle" alt="' + user.firstname + '">' +
                        onlineDot +
                        '    </div>' +
                        '    <div class="user-card-details">' +
                        '        <h5 class="user-name">' + user.firstname + ' ' + user.lastname + '</h5>' +
                        '        <p class="user-since text-muted">User email: ' + user.email + '</p>' +
                        '    </div>' +
                        '</div>'
                    );
                        });

                        // update
                        $('.user-card').click(function() {
                                var userId = $(this).data('id');
                                window.location.href = './?eid=' + btoa(userId);
                            });

                            // update




                    } else {
                        userList.html('<div class="card text-center">No users found</div>');
                    }
                }
            });
        }
        setInterval(fetchUsers, 5000);
        fetchUsers();

    </script> -->
    </div>
    </div>
</div>
<div id="bubble_clone" class="d-none">
    <div class="w-100 bubble-from d-flex align-items-start my-2">
        <img src="<?php $query = $conn->query("SELECT * FROM `users` WHERE `id` = '$_SESSION[id]'") or die(mysqli_error($conn));
	$fetch = $query->fetch_array();
	$name = $fetch['firstname'];
	$image_path = '../uploads/' . $session_image;

	$id = $fetch['id'];
    echo htmlspecialchars($image_path); ?>" class="rounded-circle border border-dark me-2 user-image" style="width: 40px; height: 40px;" alt="">
    
        <!-- session image -->
        <div class="col-auto bubble bubble-from-bg rounded" style="background-color: #add8e6;"></div>
        <div class="col-2 px-2"><a href="javascript:void(0)" class="text-white delete-message esports-trash-icon"><div class="fa fa-trash"></div></a></div>
    </div>
    <div class="w-100 bubble-to d-flex align-items-start my-2">
        <img src="<?php echo htmlspecialchars($user_to_avatar); ?>" class="rounded-circle border border-dark me-2 user-image" style="width: 40px; height: 40px;" alt="">
        <div class="col-auto bubble bubble-to-bg rounded"></div>
    </div>
</div>

<div id="user-item-clone" class="d-none">
    <a href="#" class="list-group-item list-group-item-action list-item rounded-0 esports-item">
        <div class="w-100 d-flex">
            <div class="col-auto px-1 position-relative">
                <img src="" id="user-image" class="user-search-avatar rounded-circle" alt="">
                <span class="status-indicator position-absolute rounded-circle"></span>
            </div>
            <div class="flex-grow-1 lh-1">
                <div><b class="user-name"></b></div>
                <span class="text-muted search-user-email"></span>
            </div>
        </div>
    </a>
</div>
<div id="convo-user-clone" class="d-none">
    <a href="#" class="list-group-item list-group-item-action list-item rounded-0 convo_with esports-item" data-id="">
        <div class="w-100 d-flex position-relative">
            <div class="col-2 px-1">
                <img src="" class="user-search-avatar rounded-circle" alt="">
                <span class="rounded-circle notif-count badge bg-danger"></span>
            </div>
            <div class="flex-grow-1 lh-1">
                <div class='text-truncate'><b><span class="user-name"></span><span class="text-muted search-user-email email-field"></span></b></div>
                <div class="text-muted search-user-email last-message-field text-truncate mt-2"></div>
            </div>
        </div>
    </a>
</div>
<!-- Modal HTML -->
<!-- Modal HTML with esports theme -->
<div class="modal fade" id="deleteConfirmationModal" tabindex="-1" aria-labelledby="deleteConfirmationModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content esports-modal-content">
      <div class="modal-header esports-modal-header">
        <h5 class="modal-title" id="deleteConfirmationModalLabel">Confirm Deletion</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body esports-modal-body">
        <p>Are you sure you want to delete this message?</p>
      </div>
      <div class="modal-footer esports-modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-danger" id="confirmDeleteButton">Delete</button>
      </div>
    </div>
  </div>
</div>




<script>
    var message_limit = '<?php echo $message_limit ?>';
    var message_offset = '<?php echo $message_offset ?>';
    var messages = $.parseJSON('<?php echo json_encode($messages_arr) ?>');
    var mids = $.parseJSON('<?php echo json_encode($messages_ids) ?>');
    var last_id = mids[0]
    var messageInterval;
    var nmInterval;
    var deleteInterval;
    function search_user($keyword){
        $('#list-search-items').html('')
        $('#search-loader').removeClass('d-none')
        $.ajax({
            url:'Actions.php?a=find_user',
            method:'POST',
            data:{'keyword':$keyword},
            dataType:'json',
            error:err=>{
                console.log(err)
            },
            success:function(resp){
                if(resp.length > 0){
                    Object.keys(resp).map((k)=>{
                        var list = $('#user-item-clone .list-item').clone()
                        list.attr('href','./?eid='+resp[k].id)
                        list.find('.user-name').text(resp[k].name)
                        list.find('.search-user-email').text(resp[k].users_id)
                        list.find('.user-search-avatar').attr('src',resp[k].image)
                        var statusIndicator = list.find('.status-indicator');
                    if (resp[k].statuss === 'Online') {
                        statusIndicator.addClass('online');
                    } else {
                        statusIndicator.removeClass('online');
                    }
                        $('#list-search-items').append(list)
                    })
                    $('#search-no-data').addClass('d-none')
                }else{
                    $('#search-no-data').removeClass('d-none')
                }
            },
            complete:()=>{
                $('#search-loader').addClass('d-none')
            }
        })
    }
    window.addEventListener("resize", function(){
        $('#convo-field').height('100%')
        $('#convo-field').height($('#right-panel').height() - $('#right-panel .card-header').height() - $('#message-form-holder').height()-50)
    });
    if($("#convo-field").length > 0){
    document.getElementById('convo-field').addEventListener('scroll',function(){
        if($('#convo-field').get(0).scrollTop > -30 && $('#scroll-bottom').hasClass('d-none') == false){
            $('#scroll-bottom').addClass('d-none')
        }
        if(Math.abs($('#convo-field').get(0).scrollTop) + $('#convo-field').get(0).offsetHeight + 1 >= $('#convo-field').get(0).scrollHeight && $('#prev-loader').hasClass('d-none') == true && $('#end-prev-data').hasClass('d-none') == true){
            $('#prev-loader').removeClass('d-none')
            message_offset = parseFloat(message_limit) + parseFloat(message_offset)
            setTimeout(() => {
            var convo_with = '<?php echo $convo_with ?>'
            $.ajax({
                url:'Actions.php?a=get_prev_messages',
                method:'POST',
                data:{message_offset:message_offset,message_limit:message_limit,convo_with:convo_with},
                dataType:'json',
                error:err=>{
                    console.log(err)
                    $('#prev-loader').addClass('d-none')
                },
                success:function(resp){
                    if(resp.length > 0){
                        var sid = '<?php echo $_SESSION['id'] ?>';
                        var process = new Promise((resolve)=>{
                            Object.keys(resp).map(k=>{
                                if(resp[k].from_user == sid){
                                    var bubble = $('#bubble_clone .bubble-from').clone()
                                }else{
                                    var bubble = $('#bubble_clone .bubble-to').clone()
                                }
                                bubble.find('.bubble').text(resp[k].message)
                                $('#convo-box').prepend(bubble)
                            })
                            resolve()
                        }) 
                        process.then(()=>{
                        $('#convo-field').animate({scrollTop:$('#convo-field').get(0).scrollTop - 150},'fast')
                        $('#prev-loader').addClass('d-none')
                       })
                        
                    }else{
                        $('#end-prev-data').removeClass('d-none')
                        $('#prev-loader').addClass('d-none')
                    }
                }
            })
        }, 1500);
        }else{
            // console.log('Top false')
        }
    })
}
function delete_message(id = '', myid) {
    // Store the ID and myid in the data attributes of the confirm button
    $('#confirmDeleteButton').data('id', id);
    $('#confirmDeleteButton').data('myid', myid);

    // Show the modal
    $('#deleteConfirmationModal').modal('show');
}

// Handle the click event on the "Delete" button inside the modal
$('#confirmDeleteButton').click(function() {
    var id = $(this).data('id');
    var myid = $(this).data('myid');

    // Close the modal
    $('#deleteConfirmationModal').modal('hide');

    // Proceed with the deletion
    $.ajax({
        url: 'Actions.php?a=delete_message',
        method: 'POST',
        data: { id: id },
        dataType: 'json',
        error: function(err) {
            console.log(err);
            alert('Deleting Message Failed due to error occurred while processing the action.');
        },
        success: function(resp) {
            if (resp.status === 'success') {
                $('.bubble-from[data-id="' + id + '"] .bubble').addClass('deleted').text('This message has been deleted');
                $('.bubble-from[data-id="' + id + '"]').find('.delete-message').remove();
                $('.bubble-from[data-id="' + id + '"]').removeAttr('data-id');
                $('#convo_list .convo_with[data-id="' + myid + '"]').find('.text-muted.search-user-email.text-truncate.last-message-field.mt-2').text("You: This message has been deleted");
            } else if (resp.err) {
                alert('Deleting Message Failed due to error occurred while processing the action. Error: ' + resp.err);
            } else {
                alert('Deleting Message Failed due to error occurred while processing the action.');
            }
        }
    });
});

    $(function(){
        $('#scroll-bottom>a').click(function(){
            $('#convo-field').animate({scrollTop:1},'fast')
        });
        $('#convo-field').height($('#right-panel').height() - $('#right-panel .card-header').height() - $('#message-form-holder').height() - 50);
        Object.keys(messages).map(k=>{
            console.log("asasas"+JSON.stringify(messages[k]));
            var sid = '<?php echo $_SESSION['id'] ?>';
            if(messages[k].from_user == sid){
                var bubble = $('#bubble_clone .bubble-from').clone()
            }else{
                var bubble = $('#bubble_clone .bubble-to').clone()
            }
            if(messages[k].delete_flag == 1){
                bubble.find('.bubble').addClass('deleted').text('This message has been deleted')
                bubble.find('.delete-message').remove()
            }else{
                bubble.attr('data-id',messages[k].id)
                bubble.find('.bubble').html((messages[k].message).replace('\r','<br>'))
            }
            $('#convo-box').append(bubble)
            bubble.find('.delete-message').click(function(){
                delete_message(messages[k].id, messages[k].to_user)
            })
        })
        deleteInterval = setInterval(() => {
            var ids_arr = []
            $('.bubble-from,.bubble-to').each(function(){
                if($(this).attr('data-id') != undefined){
                    ids_arr.push($(this).attr('data-id'))
                }
            })
            var ids = ids_arr.join(',')
            $.ajax({
                url:'Actions.php?a=check_deleted',
                method:'POST',
                data:{ids:ids},
                dataType:'json',
                error:err=>{
                    console.log(err)
                    clearInterval(deleteInterval)
                },
                success:function(resp){
                    
                    if(resp.length > 0){
                        console.log("meron delete");
                        Object.keys(resp).map(k=>{
                            $('.bubble-to[data-id="'+resp[k]+'"] .bubble').addClass('deleted').text('This message has been deleted')
                            $('.bubble-to[data-id="'+resp[k]+'"]').find('.delete-message').remove()
                            $('.bubble-to[data-id="'+resp[k]+'"]').removeAttr('data-id')
                        });
                        
                    }
                }
            })
        }, 750);
       messageInterval = setInterval(() => {
    var convo_with = '<?php echo $convo_with ?>';
    $.ajax({
        url: 'Actions.php?a=get_messages',
        method: 'POST',
        data: { last_id: last_id, convo_with: convo_with },
        dataType: 'json',
        error: err => {
            console.log(err);
        },
        success: function(resp) {
            if (resp.length > 0) {
                var sid = '<?php echo $_SESSION['id'] ?>';
                Object.keys(resp).map(k => {
                    var bubble;
                    var imagePath = '../uploads/'; // Path to the image directory

                    if (resp[k].from_user == sid) {
                        bubble = $('#bubble_clone .bubble-from').clone();
                        bubble.find('.user-image').attr('src', imagePath + resp[k].from_user_image);
                    } else {
                        bubble = $('#bubble_clone .bubble-to').clone();
                        bubble.find('.user-image').attr('src', imagePath + resp[k].from_user_image);
                    }

                    bubble.attr('data-id', resp[k].id);
                    if (resp[k].delete_flag == 1) {
                        bubble.find('.bubble').addClass('deleted').text('This message has been deleted');
                        bubble.find('.delete-message').remove();
                    } else {
                        bubble.find('.bubble').html((resp[k].message).replace('\r', '<br>'));
                    }
                    $('#convo-box').append(bubble);
                    bubble.find('.delete-message').click(function() {
                        delete_message(resp[k].id, resp[k].to_user);
                    });
                    last_id = resp[k].id;
                    resp[k].message = (resp[k].from_user == sid) ? "You: " + resp[k].message : resp[k].message;
                    if ($('.convo_with[data-id="' + convo_with + '"]').length > 0) {
                        var convo = $('.convo_with[data-id="' + convo_with + '"]').clone();
                        convo.find('.last-message-field').text(resp[k].message);
                        $('.convo_with[data-id="' + convo_with + '"]').remove();
                        $('#convo_list').prepend(convo);
                    } else {
                        var convo = $('#convo-user-clone .convo_with').clone();
                        convo.attr('href', "./?eid=<?php echo isset($_GET['eid']) ? $_GET['eid'] : '' ?>");
                        convo.attr('data-id', '<?php echo isset($user_to['id']) ? $user_to['id'] : '' ?>');
                        convo.find('.last-message-field').text(resp[k].message);
                        convo.find('.user-search-avatar').attr('src', '<?php echo isset($user_to_avatar) ? $user_to_avatar : '' ?>');
                        convo.find('.user-name').text('<?php echo isset($user_to_name) ? $user_to_name : '' ?>');
                        convo.find('.email-field').text(' (<?php echo isset($user_to['users_id']) ? $user_to['users_id'] : '' ?>)');
                        $('#convo_list').prepend(convo);
                    }
                });

                if ($('#convo-field').get(0).scrollTop < -200 && $('#scroll-bottom').hasClass('d-none') == true) {
                    $('#scroll-bottom').removeClass('d-none');
                } else {
                    $('#convo-field').animate({ scrollTop: 1 }, 'fast');
                }
            }
        }
    });
}, 750);

        nmInterval = setInterval(() => {
            $.ajax({
                url:'Actions.php?a=get_unread',
                data:{eid:'<?php echo isset($_GET['eid']) ? $_GET['eid'] : '' ?>'},
                method:'POST',
                dataType:'json',
                error:err=>{
                    console.log(err)
                    clearInterval(nmInterval)
                },
                success:function(resp){
                    if(resp.length > 0){
                        resp.sort((a, b) => new Date(b.date_created) - new Date(a.date_created));
                        resp.reverse();
                        Object.keys(resp).map(k=>{
                            console.log("unread:s"+JSON.stringify(resp[k]))
                            var convo_with = resp[k].convo_with;
                            if($('.convo_with[data-id="'+convo_with+'"]').length >0){
                                var convo = $('.convo_with[data-id="'+convo_with+'"]').clone()
                                convo.find('.last-message-field').text(resp[k].message)
                                convo.find('.notif-count').text(resp[k].un_read > 0 ? resp[k].un_read : '')

                                $('.convo_with[data-id="'+convo_with+'"]').remove()
                                $('#convo_list').prepend(convo)
                            }else{
                                var convo = $('#convo-user-clone .convo_with').clone()
                                convo.attr('href',"./?eid="+resp[k].eid)
                                convo.attr('data-id',resp[k].convo_with)
                                convo.find('.notif-count').text(resp[k].un_read > 0 ? resp[k].un_read : '')
                                convo.find('.last-message-field').text(resp[k].message)
                                convo.find('.user-search-avatar').attr('src',resp[k].image)
                                convo.find('.user-name').text(resp[k].name)
                                let uuid = resp[k].users_id;
                                convo.find('.email-field').text(` (${uuid})`);
                                $('#convo_list').prepend(convo)
                            }
                        })
                    }
                }
            })
        }, 750);
        $('#search').on('focus input',function(){
            if($(this).val() != ''){
                $('#search-suggest').removeClass('d-none')
                search_user($(this).val())
            }else{
                $('#search-suggest').addClass('d-none')
                $('#list-search-items').html('')
            }
        })
        $(document).click((e)=>{
            if($('#search-suggest').hasClass('d-none') != true && document.querySelector('#search-area').contains(e.target) == false)
            $('#search-suggest').addClass('d-none');
        })

        $('#message-form').submit(function(e){
            e.preventDefault();
            $('.pop_msg').remove()
            var _this = $(this)
            var _el = $('<div>')
                _el.addClass('pop_msg')
            _this.find('button').attr('disabled',true)
            _this.find('button[type="submit"]').text('Sending...')
            $.ajax({
                url:'./Actions.php?a=send_message',
                method:'POST',
                data:$(this).serialize(),
                dataType:'JSON',
                error:err=>{
                    console.log(err)
                   alert('An error occured')
                    _this.find('button[type="submit"]').text('Send')
                    _this.find('button[type="submit"]').attr('disabled',false)
                    $('#page-container,html,body').animate({scrollTop:0},'fast')
                },
                success:function(resp){
                    if(resp.status == 'success'){
                        _this.get(0).reset()
                        $('#message').trigger('focus')
                    }else{
                        _el.addClass('alert alert-danger')
                    }
                    $('#convo-field').animate({scrollTop:1},'fast')

                    
                    _this.find('button[type="submit"]').text('Send')
                    _this.find('button[type="submit"]').attr('disabled',false)
                }
            })
        })
        $('#message').on('keydown',function(e){
            if(e.which == 13 && e.shiftKey==false){
                e.preventDefault()
                $('#message-form').submit()
                // console.log(e)
            }
        })
    })
</script>
<script>
      document.addEventListener('DOMContentLoaded', () => {
  var disclaimer =  document.querySelector("img[alt='www.000webhost.com']");
   if(disclaimer){
       disclaimer.remove();
   }  
 });
      </script>