<?php

// Memuat konfigurasi database serta seluruh Model dan ViewModel
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/Models/UserModel.php';
require_once __DIR__ . '/Models/ProblemModel.php';
require_once __DIR__ . '/Models/SubmissionModel.php';
require_once __DIR__ . '/Models/TestcaseModel.php';
require_once __DIR__ . '/ViewModels/UserViewModel.php';
require_once __DIR__ . '/ViewModels/ProblemViewModel.php';
require_once __DIR__ . '/ViewModels/SubmissionViewModel.php';
require_once __DIR__ . '/ViewModels/TestcaseViewModel.php';

// Menentukan entity dan action aktif dari parameter URL (default: user -> list)
$entity = $_GET['entity'] ?? 'user';
$action = $_GET['action'] ?? 'list';

// Routing request ke ViewModel yang sesuai berdasarkan entity
if ($entity === 'user') {
    $model = new UserModel($pdo);
    $vm = new UserViewModel($model);

    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/Views/user_list.html');
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/Views/user_form.html');
            break;
        case 'edit':
            $id = (int) ($_GET['id'] ?? 0);
            echo $vm->renderForm(__DIR__ . '/Views/user_form.html', $id);
            break;
        case 'save':
            // Ambil input form lalu redirect agar refresh tidak mengirim ulang POST
            $username = trim((string) ($_POST['username'] ?? ''));
            $rating = (int) ($_POST['rating'] ?? 0);
            $problemScore = (int) ($_POST['problem_score'] ?? 0);
            $vm->addUser($username, $rating, $problemScore);
            header('Location: index.php?entity=user&action=list');
            exit;
        case 'update':
            $id = (int) ($_GET['id'] ?? 0);
            $username = trim((string) ($_POST['username'] ?? ''));
            $rating = (int) ($_POST['rating'] ?? 0);
            $problemScore = (int) ($_POST['problem_score'] ?? 0);
            $vm->updateUser($id, $username, $rating, $problemScore);
            header('Location: index.php?entity=user&action=list');
            exit;
        case 'delete':
            $id = (int) ($_GET['id'] ?? 0);
            $vm->deleteUser($id);
            header('Location: index.php?entity=user&action=list');
            exit;
        default:
            echo 'Invalid action.';
            break;
    }
} elseif ($entity === 'problem') {
    $model = new ProblemModel($pdo);
    $vm = new ProblemViewModel($model);

    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/Views/problem_list.html');
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/Views/problem_form.html');
            break;
        case 'edit':
            $id = (int) ($_GET['id'] ?? 0);
            echo $vm->renderForm(__DIR__ . '/Views/problem_form.html', $id);
            break;
        case 'save':
            $title = trim((string) ($_POST['title'] ?? ''));
            $difficulty = trim((string) ($_POST['difficulty'] ?? ''));
            $score = (int) ($_POST['score'] ?? 0);
            $vm->addProblem($title, $difficulty, $score);
            header('Location: index.php?entity=problem&action=list');
            exit;
        case 'update':
            $id = (int) ($_GET['id'] ?? 0);
            $title = trim((string) ($_POST['title'] ?? ''));
            $difficulty = trim((string) ($_POST['difficulty'] ?? ''));
            $score = (int) ($_POST['score'] ?? 0);
            $vm->updateProblem($id, $title, $difficulty, $score);
            header('Location: index.php?entity=problem&action=list');
            exit;
        case 'delete':
            $id = (int) ($_GET['id'] ?? 0);
            $vm->deleteProblem($id);
            header('Location: index.php?entity=problem&action=list');
            exit;
        default:
            echo 'Invalid action.';
            break;
    }
} elseif ($entity === 'submission') {
    // Submission membutuhkan UserModel dan ProblemModel untuk pilihan relasi di form
    $submissionModel = new SubmissionModel($pdo);
    $userModel = new UserModel($pdo);
    $problemModel = new ProblemModel($pdo);
    $vm = new SubmissionViewModel($submissionModel, $userModel, $problemModel);

    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/Views/submission_list.html');
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/Views/submission_form.html');
            break;
        case 'edit':
            $id = (int) ($_GET['id'] ?? 0);
            echo $vm->renderForm(__DIR__ . '/Views/submission_form.html', $id);
            break;
        case 'save':
            $userId = (int) ($_POST['user_id'] ?? 0);
            $problemId = (int) ($_POST['problem_id'] ?? 0);
            $status = trim((string) ($_POST['status'] ?? ''));
            $vm->addSubmission($userId, $problemId, $status);
            header('Location: index.php?entity=submission&action=list');
            exit;
        case 'update':
            $id = (int) ($_GET['id'] ?? 0);
            $userId = (int) ($_POST['user_id'] ?? 0);
            $problemId = (int) ($_POST['problem_id'] ?? 0);
            $status = trim((string) ($_POST['status'] ?? ''));
            $vm->updateSubmission($id, $userId, $problemId, $status);
            header('Location: index.php?entity=submission&action=list');
            exit;
        case 'delete':
            $id = (int) ($_GET['id'] ?? 0);
            $vm->deleteSubmission($id);
            header('Location: index.php?entity=submission&action=list');
            exit;
        default:
            echo 'Invalid action.';
            break;
    }
} elseif ($entity === 'testcase') {
    // Testcase membutuhkan ProblemModel untuk dropdown pilihan soal di form
    $testcaseModel = new TestcaseModel($pdo);
    $problemModel = new ProblemModel($pdo);
    $vm = new TestcaseViewModel($testcaseModel, $problemModel);

    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/Views/testcase_list.html');
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/Views/testcase_form.html');
            break;
        case 'edit':
            $id = (int) ($_GET['id'] ?? 0);
            echo $vm->renderForm(__DIR__ . '/Views/testcase_form.html', $id);
            break;
        case 'save':
            $problemId = (int) ($_POST['problem_id'] ?? 0);
            $input = (string) ($_POST['input'] ?? '');
            $expectedOutput = (string) ($_POST['expected_output'] ?? '');
            $vm->addTestcase($problemId, $input, $expectedOutput);
            header('Location: index.php?entity=testcase&action=list');
            exit;
        case 'update':
            $id = (int) ($_GET['id'] ?? 0);
            $problemId = (int) ($_POST['problem_id'] ?? 0);
            $input = (string) ($_POST['input'] ?? '');
            $expectedOutput = (string) ($_POST['expected_output'] ?? '');
            $vm->updateTestcase($id, $problemId, $input, $expectedOutput);
            header('Location: index.php?entity=testcase&action=list');
            exit;
        case 'delete':
            $id = (int) ($_GET['id'] ?? 0);
            $vm->deleteTestcase($id);
            header('Location: index.php?entity=testcase&action=list');
            exit;
        default:
            echo 'Invalid action.';
            break;
    }
} else {
    echo 'Invalid entity.';
}
