<?php
require_once 'core/handleForms.php';

$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Submit Excuse Letter</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-red-600 via-red-500 to-red-400 font-serif">

  <?php include 'includes/navbar.php'; ?>

  <div class="flex justify-center mt-8 px-4">
    <div class="w-full max-w-5xl">
        <div class="bg-white p-6 rounded-lg shadow-lg">

            <?php  
            if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
                $color = $_SESSION['status'] == "200" ? "text-green-600" : "text-red-600";
                echo "<p class='text-center text-lg font-semibold {$color}'>{$_SESSION['message']}</p>";
                unset($_SESSION['message'], $_SESSION['status']);
            }
            ?>

            <h2 class="text-xl font-bold text-gray-800 mb-2">Submit Excuse Letter</h2>
            <p class="text-md text-gray-800 mb-5"><b class="text-red-600">Note:</b> Please upload an excuse letter in PDF format. Make sure to include the date(s) of absence, the reason for absence, your signature, your parent/guardian’s signature, and a photo of their valid ID. Failure to comply will result in the absence being marked as unexcused.</p>

            <form method="POST" enctype="multipart/form-data" class="space-y-4">
            <div>
                <label for="excuse_letter_file" class="block text-gray-700 font-medium mb-1">Upload Excuse Letter: <b>(File Name Format: Surname_Date-of-Excuse)</b></label>
                <input type="file" name="excuse_letter_file" id="excuse_letter_file" accept=".pdf"
                class="block w-full border border-gray-300 rounded-md px-4 py-2 text-sm"
                required>
            </div>

            <button type="submit" name="submitExcuseBtn"
                class="bg-blue-600 align-right hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-md transition">
                Submit
            </button>
            </form>
      </div>
    </div>
  </div>

  <div class="container mx-auto mt-8 px-4 mb-4">
    <?php $excuseletters = $letter->getAllSubmittedExcuseLetters($user_id); ?>
    <?php if (empty($excuseletters)): ?>
        <div class="bg-yellow-100 text-yellow-800 p-4 rounded-lg text-center">
            <strong>No excuse letters to show at the moment.</strong>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto bg-white shadow-md rounded-lg">
            <table class="min-w-full table-auto">
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="py-3 px-4 text-left">Excuse Letter</th>
                        <th class="py-3 px-4 text-left">Status</th>
                        <th class="py-3 px-4 text-left">Date Submitted</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($excuseletters as $letter): ?>
                        <tr class="border-t hover:bg-gray-100">
                            <td class="py-3 px-4">
                                <a href="../<?php echo htmlspecialchars($letter['letter_file_path']); ?>" target="_blank" class="text-blue-600 hover:underline">
                                    <?php echo basename($letter['letter_file_path']); ?>
                                </a>
                            </td>

                            <td class="py-3 px-4">
                                <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full 
                                    <?php echo strtolower($letter['status']) === 'approved' ? 'bg-green-100 text-green-800' : (strtolower($letter['status']) === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800'); ?>">
                                    <?php echo htmlspecialchars($letter['status']); ?>
                                </span>
                            </td>
                            <td class="py-3 px-4"><?php echo htmlspecialchars($letter['date_submitted']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>


</body>
</html>
