<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="container">
        <h1>ユーザー管理プログラム</h1>
        <?php
        class User{
            public string $name;
            public int $age;

            public function __construct(string $name, int $age){
                $this->name = $name;
                $this->age = $age;
            }

            public function introduce(): string{
                return "こんにちは、私は" . $this->name . "です。" . $this->age . "歳です。";
            }

            public function isAdult(){
                if ($this->age >= 18){
                    $adults = "成人";
                }else{
                    $adults = "未成年";
                }

                return $this->name . "は" . $adults . "です。";
            }
        }

        $user1 = new User("田中太郎", 25);
        $user2 = new User("佐藤花子", 17);
        $user3 = new User("鈴木一郎", 30);

        echo "<h2>自己紹介</h2>";
        echo $user1->introduce() . "<br>";
        echo $user2->introduce() . "<br>";
        echo $user3->introduce();

        echo "<h2>成人判定</h2>";
        echo $user1->isAdult() . "<br>";
        echo $user2->isAdult() . "<br>";
        echo $user3->isAdult();

        ?>
    </div>
</body>
</html>