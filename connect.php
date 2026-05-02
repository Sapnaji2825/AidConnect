<?php
require_once __DIR__ . '/includes/auth.php';

verify_csrf();

if (!is_post()) {
    redirect('registration.php');
}

$firstName = trim($_POST['first_name'] ?? $_POST['FIRST_NAME'] ?? '');
$lastName = trim($_POST['last_name'] ?? $_POST['LAST_NAME'] ?? '');
$dateOfBirth = trim($_POST['date_of_birth'] ?? $_POST['dateofbirth'] ?? '');
$gender = trim($_POST['gender'] ?? $_POST['Gender'] ?? '');
$email = strtolower(trim($_POST['email'] ?? $_POST['EMAIL'] ?? ''));
$password = (string) ($_POST['password'] ?? $_POST['PASS_WORD'] ?? '');
$passwordConfirmation = (string) ($_POST['password_confirmation'] ?? $_POST['confirm_password'] ?? '');
$phone = trim($_POST['phone'] ?? $_POST['phoneR'] ?? '');
$address = trim($_POST['address'] ?? $_POST['ADD_RESSr'] ?? '');
$zipCode = trim($_POST['zip_code'] ?? $_POST['ZIP_CODE'] ?? '');

$errors = [];

if ($firstName === '' || $lastName === '') {
    $errors[] = 'First name and last name are required.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Enter a valid email address.';
}

if (!in_array($gender, genders(), true)) {
    $errors[] = 'Select a valid gender.';
}

if (calculate_age($dateOfBirth) < 13) {
    $errors[] = 'User must be at least 13 years old to register.';
}

if (strlen($password) < 8) {
    $errors[] = 'Password must be at least 8 characters.';
}

if ($password !== $passwordConfirmation) {
    $errors[] = 'Passwords do not match.';
}

if ($phone === '' || $address === '' || $zipCode === '') {
    $errors[] = 'Phone, address, and zip code are required.';
}

$statement = db()->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
$statement->execute([$email]);
if ($statement->fetch()) {
    $errors[] = 'Email is already registered.';
}

if ($errors) {
    set_form_errors($errors);
    remember_old([
        'first_name' => $firstName,
        'last_name' => $lastName,
        'date_of_birth' => $dateOfBirth,
        'gender' => $gender,
        'email' => $email,
        'phone' => $phone,
        'address' => $address,
        'zip_code' => $zipCode,
    ]);
    redirect('registration.php');
}

$statement = db()->prepare(
    'INSERT INTO users (first_name, last_name, date_of_birth, gender, email, password_hash, phone, address, zip_code)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
);

$statement->execute([
    $firstName,
    $lastName,
    $dateOfBirth,
    $gender,
    $email,
    password_hash($password, PASSWORD_BCRYPT),
    $phone,
    $address,
    $zipCode,
]);

if (is_admin()) {
    set_flash('success', 'User account created successfully.');
    redirect('dashboard.php#users');
}

set_flash('success', 'Registration successful. You can now log in.');
redirect('login.php');
