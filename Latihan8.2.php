<?php
class BankAccount
{
    private $accountNumber;
    private $balance;

    public function __construct($accountNumber, $balance)
    {
        $this->accountNumber = $accountNumber;
        $this->balance = $balance;
    }

    public function __toString()
    {
        return "Bank Account: $this->accountNumber. <br /> Balance: $$this->balance";
    }

    // Method untuk menambah saldo
    public function deposit($amount)
    {
        $this->balance += $amount;
        echo "Deposit of $$amount successful.<br />";
    }

    // Method untuk menarik saldo
    public function withdraw($amount)
    {
        if ($amount > $this->balance) {
            echo "Insufficient balance!<br />";
        } else {
            $this->balance -= $amount;
            echo "Withdrawal of $$amount successful.<br />";
        }
    }

    // Method untuk menampilkan saldo saat ini
    public function getBalance()
    {
        return $this->balance;
    }
}

// Contoh penggunaan
$account = new BankAccount('123456789', 100);
echo $account;
echo "<br />";

// Menambah saldo
$account->deposit(50);

// Menarik saldo
$account->withdraw(30);

// Menampilkan saldo akhir
echo "Final Balance: $" . $account->getBalance();
?>
