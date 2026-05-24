<?php
session_start();

// Initialize contact book in session
if (!isset($_SESSION['contacts'])) {
    $_SESSION['contacts'] = [];
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['add_contact'])) {
        $contact = [
            'name' => $_POST['name'],
            'phone' => $_POST['phone'],
            'email' => $_POST['email'],
            'id' => uniqid()
        ];
        $_SESSION['contacts'][] = $contact;
        $message = "Contact added successfully!";
    }
    
    if (isset($_POST['delete_contact'])) {
        $id = $_POST['contact_id'];
        foreach ($_SESSION['contacts'] as $key => $contact) {
            if ($contact['id'] == $id) {
                unset($_SESSION['contacts'][$key]);
                $message = "Contact deleted!";
                break;
            }
        }
        // Re-index array
        $_SESSION['contacts'] = array_values($_SESSION['contacts']);
    }
    
    if (isset($_POST['search'])) {
        $search_term = strtolower($_POST['search_term']);
        $search_results = array_filter($_SESSION['contacts'], function($contact) use ($search_term) {
            return strpos(strtolower($contact['name']), $search_term) !== false ||
                   strpos(strtolower($contact['phone']), $search_term) !== false;
        });
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact Book</title>
    <style>
        body { font-family: Arial; max-width: 800px; margin: 0 auto; padding: 20px; }
        .contact-form, .contact-list { margin: 20px 0; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        input, button { padding: 8px; margin: 5px; }
        .contact-item { border: 1px solid #eee; padding: 10px; margin: 10px 0; border-radius: 3px; }
        .message { background: #d4edda; padding: 10px; border-radius: 5px; margin: 10px 0; }
        .delete-btn { background: #dc3545; color: white; border: none; cursor: pointer; }
        .search-box { margin: 20px 0; }
    </style>
</head>
<body>
    <h1>📒 Contact Book</h1>
    
    <?php if (isset($message)): ?>
        <div class="message"><?php echo $message; ?></div>
    <?php endif; ?>
    
    <!-- Add Contact Form -->
    <div class="contact-form">
        <h3>Add New Contact</h3>
        <form method="POST">
            <input type="text" name="name" placeholder="Name" required>
            <input type="text" name="phone" placeholder="Phone" required>
            <input type="email" name="email" placeholder="Email">
            <button type="submit" name="add_contact">Add Contact</button>
        </form>
    </div>
    
    <!-- Search -->
    <div class="search-box">
        <h3>Search Contacts</h3>
        <form method="POST">
            <input type="text" name="search_term" placeholder="Search by name or phone">
            <button type="submit" name="search">Search</button>
            <button type="submit" name="show_all">Show All</button>
        </form>
    </div>
    
    <!-- Contact List -->
    <div class="contact-list">
        <h3>Your Contacts (<?php echo count($_SESSION['contacts']); ?>)</h3>
        
        <?php
        $display_contacts = isset($search_results) ? $search_results : $_SESSION['contacts'];
        
        if (empty($display_contacts)): ?>
            <p>No contacts found.</p>
        <?php else: ?>
            <?php foreach ($display_contacts as $contact): ?>
                <div class="contact-item">
                    <strong><?php echo htmlspecialchars($contact['name']); ?></strong><br>
                    📞 <?php echo htmlspecialchars($contact['phone']); ?><br>
                    ✉️ <?php echo htmlspecialchars($contact['email']); ?><br>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="contact_id" value="<?php echo $contact['id']; ?>">
                        <button type="submit" name="delete_contact" class="delete-btn" 
                                onclick="return confirm('Delete this contact?')">Delete</button>
                    </form>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>