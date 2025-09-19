<?php
date_default_timezone_set('Asia/Manila');
require_once 'core/handleForms.php';

// getting the course_id
$course_id = $_GET['course_id'] ?? '';

// array for storing the filtered excuse letters
$excuseLetters = [];

// filters the letters if course_id is set
if ($course_id !== '') {
    $excuseLetters = $letter->filterExcuseLetterSubmission($course_id);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-red-600 via-red-500 to-red-400 font-serif">

  <?php include 'includes/navbar.php'; ?>

  <div class="max-w-6xl mx-auto px-6 py-10">
    <div class="bg-white shadow-lg rounded-2xl p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Excuse Letter Records</h1>

        <?php  
        if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
            $color = $_SESSION['status'] == "200" ? "text-green-600" : "text-red-600";
            echo "<p class='text-center text-lg font-semibold {$color}'>{$_SESSION['message']}</p>";
            unset($_SESSION['message'], $_SESSION['status']);
        }
        ?>

        <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div>
                <label class="block text-black font-medium mb-1">Select Course:</label>
                <select name="course_id" class="w-full border p-2 rounded-xl focus:ring-2 focus:ring-red-400 focus:outline-none" required>
                    <option value="">Select Course</option>
                    <?php $courses = $course->getAllCourses(); ?>
                    <?php foreach ($courses as $course): ?>
                    <option value="<?= $course['course_id']; ?>" <?= $course_id == $course['course_id'] ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($course['course_name']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="flex items-end">
                <button type="submit" class="px-6 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">Filter</button>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-200">
                <thead class="bg-red-500 text-white">
                    <tr>
                        <th class="py-2 px-4 text-left">Student</th>
                        <th class="py-2 px-4 text-left">Date Submitted</th>
                        <th class="py-2 px-4 text-left">Excuse Letter</th>
                        <th class="py-2 px-4 text-left">Status</th>
                        <th class="py-2 px-4 text-left">Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($excuseLetters)): ?>
                        <?php foreach ($excuseLetters as $letter): ?>
                            <tr class="border-b hover:bg-gray-50">
                                <td class="py-2 px-4"><?= htmlspecialchars($letter['first_name'].' '.$letter['last_name']); ?></td>
                                <td class="py-2 px-4"><?= date('F j, Y', strtotime($letter['date_submitted'])); ?></td>
                                <td class="py-2 px-4">
                                    <a href="../<?= htmlspecialchars($letter['letter_file_path']); ?>" target="_blank" class="text-blue-600 hover:underline">
                                        View Letter
                                    </a>
                                </td>
                                <td class="py-2 px-4"><?= htmlspecialchars($letter['status']); ?></td>

                                <td class="py-2 px-4">
                                    <form method="POST">
                                        <input type="hidden" name="excuse_letter_id" value="<?= $letter['excuse_letter_id']; ?>">
                                        <select name="status" class="border p-2 rounded-lg">
                                            <option value="pending" <?= $letter['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="approved" <?= $letter['status'] === 'approved' ? 'selected' : ''; ?>>Approved</option>
                                            <option value="rejected" <?= $letter['status'] === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                        </select>
                                        <button type="submit" name="updateStatusBtn" class="bg-green-500 text-sm text-white rounded-lg p-2 ml-2">Update Status</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="py-4 px-4 text-center text-gray-500">No excuse letters submitted yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

</body>
</html>
