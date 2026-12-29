<?php
// Escape a value for safe output in HTML/attribute contexts.
function e($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
