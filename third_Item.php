<?php
class Student {
    private $name;
    private $courses = [];
    private $courseFee = 1450;

    public function __construct($name) {
        $this->name = $name;
    }

    // Add a course
    public function add_Course($course) {
        if (!in_array($course, $this->courses)) {
            $this->courses[] = $course;
            echo "You are now enrolled in course: $course.\n";
        } else {
            echo "You’ve already enrolled for $course.\n";

        }
    }

    // Delete a course
    public function delete_Course($course) {
        $key = array_search($course, $this->courses);
        if ($key !== false) {
            unset($this->courses[$key]);
            $this->courses = array_values($this->courses); // reindex
            echo "\n";
            echo "Course '$course' deleted successfully.\n";
        } else {
            echo "\n";
            echo "Course '$course' not found.\n";
        }
    }

    // Get tuition fee total
    public function getTuitionFee() {
        return count($this->courses) * $this->courseFee;
    }

    // Display student account
    public function display_Student_Acct_Details() {
        echo "\n";
        echo "Student: {$this->name}\n";
        echo "Course Enlistment: " . (empty($this->courses) ? "None" : implode(", ", $this->courses)) . "\n";
        echo "Current Balance: PHP " . $this->getTuitionFee() . "\n\n";
    }
}

// Instantiate
$student1 = new Student("John Carlo Tulin");

// Demonstration by calling all the methods
$student1->add_Course("TUCB 141");
$student1->add_Course("TUPD241 LAB");
$student1->add_Course("TUPD241 LEC");
$student1->add_Course("TUED141");
$student1->add_Course("TUPD141"); 


// Adding existing course to see exception handling
$student1->add_Course("TUPD241 LAB");

$student1->display_Student_Acct_Details();


$student1->delete_Course("TUPD241 LAB");
$student1->display_Student_Acct_Details();

$student1->delete_Course("TUCB 141");

// Deleting deleted course to see exception handling
$student1->delete_Course("TUCB 141");
?>
