<?php
// INCLUDE - Produces warning if file not found (script continues)
include 'optional_file.php'; // Warning if missing

// REQUIRE - Produces fatal error if file not found (script stops)
require 'critical_file.php'; // Fatal error if missing

// INCLUDE_ONCE - Includes file only once (prevents duplicate)
include_once 'config.php';
include_once 'config.php'; // Won't include again

// REQUIRE_ONCE - Requires file only once
require_once 'database.php';
require_once 'database.php'; // Won't require again

// Best practice: Use require_once for essential files
require_once 'config.php';
require_once 'functions.php';

// Use include_once for templates/optional content
include_once 'header.php';
?>