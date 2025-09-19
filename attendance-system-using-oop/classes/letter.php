<?php
require_once 'database.php';

class Letter extends Database {

    private $excuselettertable = "excuse_letters";

    // inserting excuse letter
    public function insertExcuseLetter($user_id, $course_id, $year_level, $letter_file_path) {
        $data = [
            'user_id' => $user_id,
            'course_id' => $course_id,
            'year_level' => $year_level,
            'letter_file_path' => $letter_file_path,
        ];
        return $this->insert($this->excuselettertable, $data);
    }

    // getting student course and year in users tables
    public function getStudentCourseYear($user_id) {
        $sql = "SELECT course_id, year_level 
                FROM attendance_system_users 
                WHERE user_id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$user_id]);
        return $stmt->fetch();
    }

    // getting all the submitted excuse letter by the student
    public function getAllSubmittedExcuseLetters($user_id) {
        $sql = "SELECT * FROM {$this->excuselettertable} WHERE user_id = :user_id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // updating excuse letter status
    public function updateLetterStatus($status, $excuse_letter_id) {
        $sql = "UPDATE excuse_letters 
                SET status = :status 
                WHERE excuse_letter_id = :excuse_letter_id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $stmt->bindParam(':excuse_letter_id', $excuse_letter_id, PDO::PARAM_INT);
        return $stmt->execute();
    }
    
    // filters excuse letter according to course selection
    public function filterExcuseLetterSubmission($course_id) {
        $sql = "SELECT excuse_letters.excuse_letter_id, 
                        attendance_system_users.first_name, 
                        attendance_system_users.last_name, 
                        excuse_letters.letter_file_path, 
                        excuse_letters.status, 
                        excuse_letters.date_submitted
                FROM excuse_letters
                JOIN attendance_system_users ON excuse_letters.user_id = attendance_system_users.user_id
                WHERE attendance_system_users.course_id = :course_id
                ORDER BY excuse_letters.date_submitted DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':course_id' => $course_id]);
        return $stmt->fetchAll();
    }

}
?>