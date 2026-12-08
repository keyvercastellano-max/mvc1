<?php

class TodoModel {
    public function __construct() {

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['todos'])) {
            $_SESSION['todos'] = [];
        }
    }

    public function getTodos() {
        return $_SESSION['todos'];
    }

    public function addTodo($text) {
        $text = trim($text);
        if ($text === '') return;

        $todos = $_SESSION['todos'];
        $id = count($todos) > 0 ? end($todos)['id'] + 1 : 1;

        $_SESSION['todos'][] = [
            'id' => $id,
            'text' => $text,
            'complete' => false
        ];
    }

    public function editTodo($id, $updatedText) {
        $updatedText = trim($updatedText);
        if ($updatedText === '') return;

        foreach ($_SESSION['todos'] as &$todo) {
            if ($todo['id'] == $id) {
                $todo['text'] = $updatedText;
                break;
            }
        }
    }

    public function deleteTodo($id) {
        $_SESSION['todos'] = array_values(array_filter($_SESSION['todos'], function($todo) use ($id) {
            return $todo['id'] != $id;
        }));
    }

    public function toggleTodo($id) {
        foreach ($_SESSION['todos'] as &$todo) {
            if ($todo['id'] == $id) {
                $todo['complete'] = !$todo['complete'];
                break;
            }
        }
    }
}