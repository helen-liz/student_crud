<?php
session_start();

require_once '../config/database.php';
require_once '../models/Student.php';

$db = (new Database())->connect();
$student = new Student($db);

// CREATE
if (isset($_POST['create'])) {

    if (empty($_POST['name']) || empty($_POST['email']) || empty($_POST['course'])) {
        $_SESSION['error'] = "All fields are required!";
        header("Location: ../create.php");
        exit();
    }

    $student->name = $_POST['name'];
    $student->email = $_POST['email'];
    $student->course = $_POST['course'];

    if ($student->create()) {
        $_SESSION['success'] = "Student added!";
        header("Location: ../index.php");
        exit();
    }
}

// UPDATE
if (isset($_POST['update'])) {

    if (empty($_POST['id']) || empty($_POST['name']) || empty($_POST['email']) || empty($_POST['course'])) {
        $_SESSION['error'] = "All fields are required!";
        header("Location: ../index.php");
        exit();
    }

    $student->id = $_POST['id'];
    $student->name = $_POST['name'];
    $student->email = $_POST['email'];
    $student->course = $_POST['course'];

    if ($student->update()) {
        $_SESSION['success'] = "Student updated!";
        header("Location: ../index.php");
        exit();
    }
}

// DELETE
if (isset($_GET['delete'])) {

    $student->id = $_GET['delete'];

    if ($student->delete()) {
        $_SESSION['success'] = "Student deleted!";
        header("Location: ../index.php");
        exit();
    }
}