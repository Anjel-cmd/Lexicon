<?php
// Start the session to gain access to all session variables.
// This is the first and most crucial step for any session-related operation.
session_start();

// Unset all of the session variables. This clears the user's data from the session,
// effectively logging them out.
$_SESSION = array();

// If the session uses cookies, it's a good practice to clear the session cookie as well.
// This ensures that the user's browser no longer holds the session ID.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Finally, destroy the session. This deletes the session file on the server.
session_destroy();

// Redirect the user to the homepage or login page.
// The `Location` header is used for redirection.
header("Location: index.php");

// It's crucial to call `exit()` after a header redirect to prevent any further code
// from being executed and to ensure the redirect happens immediately.
exit();
?>
