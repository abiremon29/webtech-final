
<?php
session_start();

// Initialize lists
if (!isset($_SESSION['meals'])) {
    $_SESSION['meals'] = [];
}

if (!isset($_SESSION['templates'])) {
    $_SESSION['templates'] = [];
}

$message = "";
$result = "";

// Recipe list
$recipes = [
    "Egg Sandwich - egg, bread, onion",
    "Vegetable Khichuri - rice, potato, carrot",
    "Chicken Biryani - chicken, rice, onion",
    "Pasta - pasta, tomato, cheese"
];

// Ingredient Search
if (isset($_POST['search'])) {

    $ingredient = strtolower(trim($_POST['ingredient']));

    if ($ingredient == "") {
        $message = "Please enter an ingredient.";
    } else {

        foreach ($recipes as $recipe) {
            if (strpos(strtolower($recipe), $ingredient) !== false) {
                $result .= $recipe . "<br>";
            }
        }

        if ($result == "") {
            $message = "No recipe found.";
        }
    }
}

// Add Meal
if (isset($_POST['addMeal'])) {

    $day = $_POST['day'];
    $type = $_POST['mealType'];
    $recipe = $_POST['recipe'];

    if ($day == "" || $type == "" || $recipe == "") {
        $message = "All meal fields are required.";
    } else {

        $meal = $day . " - " . $type . " - " . $recipe;

        $_SESSION['meals'][] = $meal;

        $message = "Meal added successfully.";
    }
}

// Save Template
if (isset($_POST['saveTemplate'])) {

    if (count($_SESSION['meals']) == 0) {
        $message = "Please add a meal first.";
    } else {

        $_SESSION['templates'][] = $_SESSION['meals'];

        $message = "Meal plan template saved.";
    }
}

// Generate Shopping List
if (isset($_POST['shoppingList'])) {

    if (count($_SESSION['meals']) == 0) {
        $message = "Please add a meal first.";
    } else {

        $shopping = [];

        foreach ($_SESSION['meals'] as $meal) {

            if (strpos($meal, "Egg Sandwich") !== false) {
                $shopping[] = "Egg, Bread, Onion";
            }

            elseif (strpos($meal, "Vegetable Khichuri") !== false) {
                $shopping[] = "Rice, Potato, Carrot";
            }

            elseif (strpos($meal, "Chicken Biryani") !== false) {
                $shopping[] = "Chicken, Rice, Onion";
            }

            elseif (strpos($meal, "Pasta") !== false) {
                $shopping[] = "Pasta, Tomato, Cheese";
            }
        }

        $shopping = array_unique($shopping);

        $result = implode("<br>", $shopping);
    }
}

// Update Profile
if (isset($_POST['updateProfile'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);

    if ($name == "" || $email == "") {
        $message = "All profile fields are required.";
    }

    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
    }

    else {
        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;

        $message = "Profile updated successfully.";
    }
}

// Change Password
if (isset($_POST['changePassword'])) {

    $password = $_POST['password'];

    if ($password == "") {
        $message = "Password is required.";
    }

    elseif (strlen($password) < 8) {
        $message = "Password must be at least 8 characters.";
    }

    else {
        $message = "Password validation successful.";
    }
}

// Logout
if (isset($_POST['logout'])) {

    session_destroy();

    header("Location: index.php");
    exit();
}

// Default Profile
$name = $_SESSION['name'] ?? "Student";
$email = $_SESSION['email'] ?? "student@example.com";

?>

<!DOCTYPE html>
<html>
<head>
    <title>Recipe Book and Meal Planner</title>

    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
            margin: 0;
        }

        .header {
            background: #2c7a4b;
            color: white;
            text-align: center;
            padding: 20px;
        }

        .menu {
            background: #333;
            padding: 15px;
            text-align: center;
        }

        .menu a {
            color: white;
            text-decoration: none;
            margin: 10px;
        }

        .container {
            width: 80%;
            margin: auto;
        }

        .box {
            background: white;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
        }

        input, select {
            display: block;
            padding: 10px;
            margin: 10px 0;
            width: 90%;
        }

        button {
            background: #2c7a4b;
            color: white;
            padding: 10px 15px;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background: #1d5c36;
        }

        .message {
            color: blue;
            font-weight: bold;
        }

        .result {
            color: green;
        }
    </style>
</head>

<body>

<div class="header">
    <h2>Recipe Book and Meal Planner</h2>
    <p>Welcome, Student</p>
</div>

<div class="menu">
    <a href="#home">Home</a>
    <a href="#search">Ingredient Search</a>
    <a href="#meal">Meal Planning</a>
    <a href="#templates">Templates</a>
    <a href="#shopping">Shopping List</a>
    <a href="#profile">Profile</a>
    <a href="#password">Change Password</a>

    <form method="POST" style="display:inline;">
        <button type="submit" name="logout">Logout</button>
    </form>
</div>

<div class="container">

    <?php if ($message != "") { ?>
        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <div id="home" class="box">
        <h2>Student Dashboard</h2>
        <p>Welcome to your personal meal planner.</p>
        <p>Search recipes, plan meals and make shopping lists.</p>
    </div>

    <!-- Ingredient Search -->
    <div id="search" class="box">
        <h2>1. Ingredient Search</h2>

        <form method="POST">
            <input type="text" name="ingredient"
                   placeholder="Enter ingredient">

            <button type="submit" name="search">
                Search
            </button>
        </form>

        <p class="result">
            <?php echo $result; ?>
        </p>
    </div>

    <!-- Meal Planning -->
    <div id="meal" class="box">
        <h2>2. Quick Meal Planning</h2>

        <form method="POST">

            <label>Select Day:</label>

            <select name="day">
                <option value="">Select Day</option>
                <option>Monday</option>
                <option>Tuesday</option>
                <option>Wednesday</option>
                <option>Thursday</option>
                <option>Friday</option>
                <option>Saturday</option>
                <option>Sunday</option>
            </select>

            <label>Select Meal:</label>

            <select name="mealType">
                <option value="">Select Meal</option>
                <option>Breakfast</option>
                <option>Lunch</option>
                <option>Dinner</option>
            </select>

            <label>Select Recipe:</label>

            <select name="recipe">
                <option value="">Select Recipe</option>
                <option>Egg Sandwich</option>
                <option>Vegetable Khichuri</option>
                <option>Chicken Biryani</option>
                <option>Pasta</option>
            </select>

            <button type="submit" name="addMeal">
                Add Meal
            </button>

        </form>

        <h3>Your Meal Plan</h3>

        <?php
        foreach ($_SESSION['meals'] as $meal) {
            echo htmlspecialchars($meal) . "<br>";
        }
        ?>
    </div>

    <!-- Templates -->
    <div id="templates" class="box">
        <h2>3. Save Meal Plan Templates</h2>

        <form method="POST">
            <button type="submit" name="saveTemplate">
                Save Current Meal Plan
            </button>
        </form>

        <?php
        foreach ($_SESSION['templates'] as $i => $template) {
            echo "Template " . ($i + 1) . ": ";

            echo htmlspecialchars(implode(", ", $template));

            echo "<br>";
        }
        ?>
    </div>

    <!-- Shopping List -->
    <div id="shopping" class="box">
        <h2>4. Generate Shopping List</h2>

        <form method="POST">
            <button type="submit" name="shoppingList">
                Generate List
            </button>
        </form>

        <p class="result">
            <?php echo $result; ?>
        </p>
    </div>

    <!-- Profile -->
    <div id="profile" class="box">
        <h2>My Profile</h2>

        <form method="POST">

            <label>Name:</label>

            <input type="text" name="name"
                   value="<?php echo htmlspecialchars($name); ?>">

            <label>Email:</label>

            <input type="email" name="email"
                   value="<?php echo htmlspecialchars($email); ?>">

            <button type="submit" name="updateProfile">
                Update Profile
            </button>

        </form>
    </div>

    <!-- Change Password -->
    <div id="password" class="box">
        <h2>Change Password</h2>

        <form method="POST">

            <input type="password" name="password"
                   placeholder="Enter new password">

            <button type="submit" name="changePassword">
                Change Password
            </button>

        </form>
    </div>

</div>

</body>
</html>
