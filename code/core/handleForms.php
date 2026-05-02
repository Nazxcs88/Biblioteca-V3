<?php 

require_once 'dbConfig.php'; 
require_once 'models.php';

// ===================== USER HANDLERS =====================

// Handle user registration
if (isset($_POST['registerUserBtn'])) {

	$username = $_POST['username'];
	$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

	if (!empty($username) && !empty($password)) {

		$insertQuery = insertNewUser($pdo, $username, $password);

		if ($insertQuery) {
			header("Location: ../login.php");
		}
		else {
			header("Location: ../register.php");
		}
	}

	else {
		$_SESSION['message'] = "Please make sure the input fields are not empty for registration!";
		header("Location: ../register.php");
	}

}

// Handle user login
if (isset($_POST['loginUserBtn'])) {

	$username = $_POST['username'];
	$password = $_POST['password'];

	if (!empty($username) && !empty($password)) {

		$loginQuery = loginUser($pdo, $username, $password);
	
		if ($loginQuery) {
			header("Location: ../index.php");
		}
		else {
			header("Location: ../login.php");
		}

	}

	else {
		$_SESSION['message'] = "Please make sure the input fields are not empty for the login!";
		header("Location: ../login.php");
	}
 
}

// Handle user logout
if (isset($_GET['logoutAUser'])) {
	unset($_SESSION['username']);
	header('Location: ../login.php');
}


// ===================== AUTHOR HANDLERS =====================

// Handle inserting a new author
if (isset($_POST['insertAuthorBtn'])) {

	$query = insertAuthor($pdo, $_POST['firstName'], 
		$_POST['lastName'], $_POST['publisher'], $_POST['specialization'], $_SESSION['username']);

	if ($query) {
		header("Location: ../index.php");
	}
	else {
		echo "Insertion failed";
	}

}

// Handle updating an existing author
if (isset($_POST['editAuthorBtn'])) {
	$query = updateAuthor($pdo, $_POST['firstName'], $_POST['lastName'], 
		$_POST['publisher'], $_POST['specialization'], $_GET['author_id'], $_SESSION['username']);

	if ($query) {
		header("Location: ../index.php");
	}

	else {
		echo "Edit failed";
	}

}

// Handle deleting an author
if (isset($_POST['deleteAuthorBtn'])) {
	$query = deleteAuthor($pdo, $_GET['author_id']);

	if ($query) {
		header("Location: ../index.php");
	}

	else {
		echo "Deletion failed";
	}
}


// ===================== GENRE HANDLERS =====================

// Handle inserting a new genre
if (isset($_POST['insertGenreBtn'])) {

	$query = insertGenre($pdo, $_POST['genreName'], $_POST['description'], $_SESSION['username']);

	if ($query) {
		header("Location: ../index.php");
	}
	else {
		echo "Insertion failed";
	}

}

// Handle updating an existing genre
if (isset($_POST['editGenreBtn'])) {
	$query = updateGenre($pdo, $_POST['genreName'], $_POST['description'], $_GET['genre_id'], $_SESSION['username']);

	if ($query) {
		header("Location: ../index.php");
	}
	else {
		echo "Edit failed";
	}

}

// Handle deleting a genre
if (isset($_POST['deleteGenreBtn'])) {
	$query = deleteGenre($pdo, $_GET['genre_id']);

	if ($query) {
		header("Location: ../index.php");
	}
	else {
		echo "Deletion failed";
	}
}


// ===================== BOOK HANDLERS =====================

// Handle inserting a new book
if (isset($_POST['insertNewBookBtn'])) {
	$query = insertBook($pdo, $_POST['title'], $_POST['edition'], $_POST['datePublished'], $_POST['description'], $_POST['bookRating'], $_GET['author_id'], $_POST['genreId'], $_SESSION['username']);

	if ($query) {
		header("Location: ../viewbooks.php?author_id=" .$_GET['author_id']);
	}
	else {
		echo "Insertion failed";
	}
}

// Handle updating an existing book
if (isset($_POST['editBookBtn'])) {
	$query = updateBook($pdo, $_POST['title'], $_POST['edition'], $_POST['datePublished'], $_POST['description'], $_POST['bookRating'], $_GET['book_id'], $_SESSION['username']);

	if ($query) {
		header("Location: ../viewbooks.php?author_id=" .$_GET['author_id']);
	}
	else {
		echo "Update failed";
	}

}

// Handle deleting a book
if (isset($_POST['deleteBookBtn'])) {
	$query = deleteBook($pdo, $_GET['book_id']);

	if ($query) {
		header("Location: ../viewbooks.php?author_id=" .$_GET['author_id']);
	}
	else {
		echo "Deletion failed";
	}
}



?>
