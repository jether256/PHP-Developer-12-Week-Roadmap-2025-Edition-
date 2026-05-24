<?php
// Create a todo list application that:
// 1. Stores tasks in a JSON file
// 2. Can add, complete, and delete tasks
// 3. Shows pending and completed tasks separately
// 4. Persists data between page loads

// Your code here...








$todo_file = 'todos.json';

// Load existing tasks
if (file_exists($todo_file)) {
    $todos = json_decode(file_get_contents($todo_file), true);
} else {
    $todos = ['pending' => [], 'completed' => []];
}

// Handle actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add'])) {
        $todos['pending'][] = ['id' => uniqid(), 'task' => $_POST['task'], 'created' => date('Y-m-d H:i:s')];
    } elseif (isset($_POST['complete'])) {
        foreach ($todos['pending'] as $key => $todo) {
            if ($todo['id'] == $_POST['id']) {
                $todos['completed'][] = $todo;
                unset($todos['pending'][$key]);
                break;
            }
        }
        $todos['pending'] = array_values($todos['pending']);
    } elseif (isset($_POST['delete'])) {
        foreach (['pending', 'completed'] as $status) {
            foreach ($todos[$status] as $key => $todo) {
                if ($todo['id'] == $_POST['id']) {
                    unset($todos[$status][$key]);
                    break;
                }
            }
            $todos[$status] = array_values($todos[$status]);
        }
    }
    file_put_contents($todo_file, json_encode($todos));
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}
?>