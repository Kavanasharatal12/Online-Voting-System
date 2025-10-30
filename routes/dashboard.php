<?php
session_start();

if(!isset($_SESSION['userdata'])){
    header("location: ../");
    exit();
}

$userdata = $_SESSION['userdata'];

if($userdata['status'] == 0){
    $status = '<b style="color:red">Not Voted</b>';
} else {
    $status = '<b style="color:green">Voted</b>';
}

if(!isset($_SESSION['groupsdata'])){
    $_SESSION['groupsdata'] = [
        ['id'=>1, 'name'=>'Group A', 'photo'=>'groupA.jpg', 'votes'=>0],
        ['id'=>2, 'name'=>'Group B', 'photo'=>'groupB.jpg', 'votes'=>0],
        ['id'=>3, 'name'=>'Group C', 'photo'=>'groupC.jpg', 'votes'=>0],
    ];
}

$groupsdata = $_SESSION['groupsdata'];
?>

<html>
<head>
    <title>Online Voting System - Dashboard</title>
    <link rel="stylesheet" href="../CSS/stylesheet.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            margin: 0;
            padding: 0;
        }
        #headerSection {
            background-color: #2c3e50;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        #headerSection h1 {
            margin: 0;
            font-size: 22px;
        }
        #backbtn, #logoutbtn, #votebtn, #voted {
            padding: 8px 15px;
            font-size: 14px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
        }
        #backbtn, #logoutbtn, #votebtn { background-color: #3498db; color: white; }
        #voted { background-color: green; color: white; }
        #mainpanel {
            display: flex;
            gap: 20px;
            padding: 20px;
        }
        #Profile, #Group {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }
        #Profile {
            flex: 1;
            max-width: 30%;
            text-align: center;
        }
        #Profile img {
            border-radius: 50%;
        }
        #Group {
            flex: 2;
        }
        .group-card {
            background: #f9f9f9;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 4px rgba(0,0,0,0.1);
        }
        .group-info {
            flex: 1;
        }
        .group-card img {
            border-radius: 8px;
            margin-left: 15px;
        }
    </style>
</head>
<body>
    <div id="headerSection">
        <a href="../"><button id="backbtn">Back</button></a>
        <h1>Online Voting System</h1>
        <a href="logout.php"><button id="logoutbtn">Logout</button></a>
    </div>

    <div id="mainpanel">
        <div id="Profile">
            <img src="../uploads/<?php echo $userdata['photo']?>" height="100" width="100"><br><br>
            <b>Name:</b> <?php echo $userdata['name']?><br><br>
            <b>Mobile:</b> <?php echo $userdata['mobile']?><br><br>
            <b>Address:</b> <?php echo $userdata['address']?><br><br>
            <b>Status:</b> <?php echo $status?><br><br>
        </div>

        <div id="Group">
            <?php
            if(!empty($groupsdata)){
                foreach($groupsdata as $group){
                    ?>
                    <div class="group-card">
                        <div class="group-info">
                            <b>Group Name:</b> <?php echo $group['name']?><br><br>
                            <b>Group votes:</b> <?php echo $group['votes']?><br><br>
                            <form action="../api/vote.php" method="POST">
                                <input type="hidden" name="gvotes" value="<?php echo $group['votes']?>">
                                <input type="hidden" name="gid" value="<?php echo $group['id']?>">
                                <?php if($userdata['status'] == 0){ ?>
                                    <input type="submit" name="votebtn" value="Vote" id="votebtn">
                                <?php } else { ?>
                                    <button disabled type="button" id="voted">Voted</button>
                                <?php } ?>
                            </form>
                        </div>
                        <img src="../uploads/<?php echo $group['photo']?>" height="100" width="100">
                    </div>
                    <?php
                }
            } else {
                echo "<b>No groups available.</b>";
            }
            ?>
        </div>
    </div>
</body>
</html>
