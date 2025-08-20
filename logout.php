<?php
session_start();
session_destroy();
?>
<script>
    alert('Logout Completed');
    window.location.href = "login";
</script>