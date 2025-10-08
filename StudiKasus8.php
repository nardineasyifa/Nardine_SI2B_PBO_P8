<?php
// Membuat dua custom exception dengan fungsi errorMessage()
class EmailFormatException extends Exception {
    public function errorMessage() {
        // Pesan error lengkap untuk kesalahan format email
        $errorMsg = 'Error on line ' . $this->getLine() . ' in ' . $this->getFile() .
        ': <b>' . $this->getMessage() . '</b> is not a valid E-Mail address';
        return $errorMsg;
    }
}

class EmailContentException extends Exception {
    public function errorMessage() {
        // Pesan error lengkap untuk kesalahan isi email (tidak mengandung lab4/lab5)
        $errorMsg = 'Error on line ' . $this->getLine() . ' in ' . $this->getFile() .
        ': <b>' . $this->getMessage() . '</b>';
        return $errorMsg;
    }
}

// Array data email
$emails = [
    "lab4a@polsub.ac.id",
    "lab4b@polsub.ac.id",
    "lab4c@polsub.ac.id",
    "lab4d@polsub.ac.id",
    "lab5a@polsub.ac.id",
    "lab5b@polsub.ac.id",
    "lab5c@polsub.ac.id",
    "someone@example.com"
];

$lab4Count = 0;
$lab5Count = 0;
$invalidCount = 0;

foreach ($emails as $index => $email) {
    try {
        // Cek format email valid atau tidak
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new EmailFormatException($email);
        }

        // Cek apakah mengandung kata lab4 atau lab5
        if (strpos($email, "lab4") !== false) {
            echo "$email mengandung kata 'lab4' dan E-mail valid<br>";
            $lab4Count++;
        } elseif (strpos($email, "lab5") !== false) {
            echo "$email mengandung kata 'lab5' dan E-mail valid<br>";
            $lab5Count++;
        } else {
            // Jika tidak mengandung lab4/lab5 lempar exception
            throw new EmailContentException("$email tidak mengandung kata 'lab4/lab5' dan tidak valid");
        }

    } catch (EmailContentException $e) {
        echo $e->errorMessage() . "<br>";
        $invalidCount++;
    } catch (EmailFormatException $e) {
        echo $e->errorMessage() . "<br>";
        $invalidCount++;
    }
}

// Menampilkan hasil akhir
echo "<br>Terdapat $lab4Count email lab 4 dan $lab5Count email lab 5<br>";
echo "Terdapat $invalidCount email bukan lab4/lab5";
?>
