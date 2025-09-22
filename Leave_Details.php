<?php 
session_start();
include "connection.php";

if (isset($_SESSION['pin'])) {

?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="css/leaveapp.css"> 
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <title>leaveapply</title>


    <!-- ================= Favicon ================== -->
    <!-- Standard -->
    <link rel="shortcut icon" href="http://placehold.it/64.png/000/fff">
    <!-- Retina iPad Touch Icon-->
    <link rel="apple-touch-icon" sizes="144x144" href="http://placehold.it/144.png/000/fff">
    <!-- Retina iPhone Touch Icon-->
    <link rel="apple-touch-icon" sizes="114x114" href="http://placehold.it/114.png/000/fff">
    <!-- Standard iPad Touch Icon-->
    <link rel="apple-touch-icon" sizes="72x72" href="http://placehold.it/72.png/000/fff">
    <!-- Standard iPhone Touch Icon-->
    <link rel="apple-touch-icon" sizes="57x57" href="http://placehold.it/57.png/000/fff">

    <!-- Styles -->
    <link href="css/lib/calendar2/semantic.ui.min.css" rel="stylesheet">
    <link href="css/lib/calendar2/pignose.calendar.min.css" rel="stylesheet">
    <link href="css/lib/font-awesome.min.css" rel="stylesheet">
    <link href="css/lib/themify-icons.css" rel="stylesheet">
    <link href="css/lib/menubar/sidebar.css" rel="stylesheet">
    <link href="css/lib/bootstrap.min.css" rel="stylesheet">
    <link href="css/lib/helper.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons+Sharp">
</head>

<body class="bg-light">
<div class="sidebar sidebar-hide-to-small sidebar-shrink sidebar-gestures">
        <div class="nano" >
            <div class="nano-content">
                <ul >
                    <div class="logo" ><a href="Dashboard.php" >
                            <img src="images/logo.png" alt="" /><span >LEAVE MAINTANENCE SYSTEM</span></a></div> 
                    <li><a href="Dashboard.php" ><i class="ti-layout-grid2-alt" ></i> Dashboard</a></li>                    
                   
                            <li><a href="Leave_Application.php"><i class="ti-calendar"></i>Formal Leave Apply</a></li>

                        <li><a class="sidebar-sub-toggle"><i class="ti-user"></i> Profile <span
                                class="sidebar-collapse-icon ti-angle-down"></span></a>
                        <ul>
                            <li><a href="Profile.php">View Profile</a></li>
                            <li><a href="Proflie_Manage.php">Profile Management</a></li>
                        </ul></li>
                    <li><a href="PIN_Change.php"><i class="ti-key"></i> PIN Change</a></li>
                    <li><a href="Leave_Details.php"><i class="ti-list"></i> Leave Details</a></li>         
                                           
                    <li><a href="index.php"><i class="ti-close"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </div>
    <!-- /# sidebar -->

    <!-- nav bar start -->
    <div class="header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="float-left">
                        <div class="hamburger sidebar-toggle">
                            <span class="line"></span>
                            <span class="line"></span>
                            <span class="line"></span>
                        </div>
                    </div>
                    <div class="float-right">
                    <div class="row">
                            <div class="col-md-2"></div>
                            <div class="col-md-4">
                            <?php include 'Profile3.php'; ?>
                            </div>
                            <div class="col-md-6">
                            <div class="dropdown dib">
                            <div class="header-icon" data-toggle="dropdown">
                                <span class="user-avatar"><?php echo $_SESSION['empname']; ?>                                    
                                </span>                                
                            </div>
                            </div> 
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
        <!-- /# sidebar -->



    <div class="content-wrap">
        <div class="main">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 p-r-0 title-margin-right">
                        <div class="page-header">
                            <div class="page-title">
                                <h1>Hello, <span>Welcome Here</span></h1>
                            </div>
                        </div>
                    </div>
              
                    <!-- /# column -->
                    <div class="col-lg-4 p-l-0 title-margin-left">
                        <div class="page-header">
                            <div class="page-title">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="Dashboard.php">Dashboard</a></li>
                                    <li class="breadcrumb-item active">Leave Details</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <!-- /# column -->
                </div>
                <!-- /# row -->
                <center>
                <section id="main-content">

                    <div class="row">
                        <h5>Available Leaves</h5>
                        <hr style="background-color:black; display: block; margin-top: 0.5em; margin-bottom: 1em; margin-left: auto; margin-right: auto; border-style: inset; border-width: 3px;">                                 
                        <div class="col-md-4">
                            <div class="list-group" style="margin-left:30px; margin-right:30px;">
                                <a href="#" class="list-group-item visitor">
                                    <h3 class="pull-right">
                                        
                                    </h3>     
                                    <?php
                                        $sql2="SELECT (21-(SUM(total_days))) FROM leave_details WHERE Status = 1 AND Empid='".$_SESSION['empid']."' AND CL_id='CL1' AND ((YEAR(FromDate)) = (YEAR(curdate())) OR (YEAR(ToDate)) = (YEAR(curdate())))";
                                        $res2=mysqli_query($con,$sql2);
                                        while($row=mysqli_fetch_assoc($res2)) 
                                        {
                                            $blnc_leaves1=$row['(21-(SUM(total_days)))']; 
                                            
                                            if(is_null($blnc_leaves1))
                                            {
                                                $bl1=21;
                                            }
                                            else
                                            {
                                                $str=(string)$blnc_leaves1;
                                                $rslt=(int)substr($str,-2);
                                                $rslt1=(int)substr($str,0,2);
                                                $rslt2=intval($rslt1);

                                                if($rslt==0)
                                                {
                                                    $bl1=$rslt2;
                                                }
                                                else 
                                                {
                                                    $bl1=$blnc_leaves1;
                                                }
                                            }
                                    ?>
                                    <hr style="background-color:black; display: block; margin-top: 0.4em; margin-bottom: 1em; margin-left: auto; margin-right: auto; border-style: inset; border-width: 1px;">                          
                                    <h4 class="list-group-item-heading count">
                                    <?php echo $bl1;}?></h4>
                                    <p class="list-group-item-text">
                                        Medical Leave</p>
                                        <hr style="background-color:black; display: block; margin-top: 0.4em; margin-bottom: 1em; margin-left: auto; margin-right: auto; border-style: inset; border-width: 1px;">
                                </a>                                
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="list-group" style="margin-left:30px; margin-right:30px;">
                                <a href="#" class="list-group-item facebook-like">
                                    <h3 class="pull-right">
                                    
                                    </h3>
                                    <?php
                                        $sql4="SELECT (14-(SUM(total_days))) FROM leave_details WHERE Status = 1 AND Empid='".$_SESSION['empid']."' AND CL_id='CL2' AND ((YEAR(FromDate)) = (YEAR(curdate())) OR (YEAR(ToDate)) = (YEAR(curdate())))";
                                        $res4=mysqli_query($con,$sql4);
                                        while($row=mysqli_fetch_assoc($res4)) 
                                        {
                                            $blnc_leaves3=$row['(14-(SUM(total_days)))'];                     

                                            if(is_null($blnc_leaves3))
                                            {
                                                $bl3=14;
                                            }
                                            else
                                            {
                                                $str=(string)$blnc_leaves3;
                                                $rslt=(int)substr($str,-2);
                                                $rslt1=(int)substr($str,0,2);
                                                $rslt2=intval($rslt1);

                                                if($rslt==0)
                                                {
                                                    $bl3=$rslt2;
                                                }
                                                else 
                                                {
                                                    $bl3=$blnc_leaves3;
                                                }
                                            }
                                    ?>
                                    <hr style="background-color:black; display: block; margin-top: 0.4em; margin-bottom: 1em; margin-left: auto; margin-right: auto; border-style: inset; border-width: 1px;">
                                    <h4 class="list-group-item-heading count">
                                    <?php echo $bl3;}?></h4>
                                    <p class="list-group-item-text">
                                        Annual Leave</p>
                                    
                                        <hr style="background-color:black; display: block; margin-top: 0.4em; margin-bottom: 1em; margin-left: auto; margin-right: auto; border-style: inset; border-width: 1px;">
                                </a>
                            </div>                                        
                        </div>
                        <div class="col-md-4">
                            <div class="list-group" style="margin-left:30px; margin-right:30px;">
                                <a href="#" class="list-group-item google-plus">
                                    <h3 class="pull-right">
                                        
                                    </h3>
                                    <?php
                                        $sql3="SELECT (7-(SUM(total_days))) FROM leave_details WHERE Status = 1 AND Empid='".$_SESSION['empid']."' AND CL_id='CL3' AND ((YEAR(FromDate)) = (YEAR(curdate())) OR (YEAR(ToDate)) = (YEAR(curdate())))";
                                        $res3=mysqli_query($con,$sql3);
                                        while($row=mysqli_fetch_assoc($res3)) 
                                        {
                                            $blnc_leaves2=$row['(7-(SUM(total_days)))'];                     

                                            if(is_null($blnc_leaves2))
                                            {
                                                $bl2="07";
                                            }
                                            else
                                            {
                                                $str=(string)$blnc_leaves2;
                                                $rslt=(int)substr($str,-2);
                                                $rslt1=(int)substr($str,0,2);
                                                $rslt2=intval($rslt1);

                                                if($rslt==0)
                                                {
                                                    $bl2=$rslt2;
                                                }
                                                else 
                                                {
                                                    $bl2=$blnc_leaves2;
                                                } 
                                            }
                                    ?>
                                    <hr style="background-color:black; display: block; margin-top: 0.4em; margin-bottom: 1em; margin-left: auto; margin-right: auto; border-style: inset; border-width: 1px;">
                                    <h4 class="list-group-item-heading count">
                                    <?php echo $bl2;}?></h4>
                                    <p class="list-group-item-text">
                                        Casual Leave</p>
                                        <hr style="background-color:black; display: block; margin-top: 0.4em; margin-bottom: 1em; margin-left: auto; margin-right: auto; border-style: inset; border-width: 1px;">
                                </a> 
                            </div>
                        </div>
                    </div>

                    <br>
                    <br>

                    

    <div class="content-wrap">
        <div class="main">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 p-r-0 title-margin-right" style="width:100%;">
                        <div class="page-header">
                            <div class="page-title">                                
                            <h5>Leave History</h5>
                                <hr style="background-color:black; display: block; margin-top: 0.5em; margin-bottom: 1em; margin-left: auto; margin-right: auto; border-style: inset; border-width: 3px;">
                            </div>
                        </div>
                    </div>                    
                </div>
                <!-- /# row -->
                <section id="main-content">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="bootstrap-data-table-panel">
                                    <div class="table-responsive">
                                        <table  id="bootstrap-data-table-export" class="table table-striped table-bordered">
                                        <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th style="color:#9d1d40;"  align="center">Leave Type</th>
                                                    <th style="color:#9d1d40;" align="center">From Date</th>
                                                    <th style="color:#9d1d40;" align="center">To Date</th>
                                                    <th style="color:#9d1d40;" align="center"> Leave Days </th>
                                                    <th style="color:#9d1d40;" align="center">Status</th>
                                                    <th style="color:#9d1d40;" align="center">Admin's Remark</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            <?php
                                        $id=1;
                                        $sql="SELECT c.LeaveType, l.FromDate, l.ToDate, l.total_days, l.Status, l.Remark FROM  leave_details AS l INNER JOIN commanleave AS c ON l.CL_id=c.CL_id  WHERE Empid='".$_SESSION['empid']."' AND (YEAR(l.AppliedDate)=YEAR(curdate()) OR YEAR(l.FromDate)=YEAR(curdate()) OR YEAR(l.ToDate)=YEAR(curdate()))";
                                        $res=mysqli_query($con,$sql);
            
                                        if($res)
                                        {
                                            while($row=mysqli_fetch_assoc($res))
                                            {                                                  
                                                $tl=$row['LeaveType'];
                                                $from=$row['FromDate'];
                                                $to=$row['ToDate'];
                                                $totdys=$row['total_days'];
                                                $Status=$row['Status'];
                                                $remark=$row['Remark'];
                                                
                                                if($Status==0)
                                                {
                                                    $status='<span style="color: blue">Pending </span>';
                                                }
                                                else if($Status==1)
                                                {
                                                    $status='<span style="color: green">Approved </span>';
                                                }
                                                else
                                                {
                                                    $status='<span style="color: red">Declined </span>';
                                                }   
                                                

                                                $str=(string)$totdys;
                                                $rslt=(int)substr($str,-2);
                                                $rslt1=(int)substr($str,0,2);
                                                $rslt2=intval($rslt1);

                                                if($rslt==0)
                                                {
                                                    $tot=$rslt2;
                                                }
                                                else 
                                                {
                                                    $tot=$totdys;
                                                }   
                                                       


                                                ?>
                                                <tr>
                                                <td scope="row"><?php echo $id++; ?> </td>
                                                    <td><?php echo $tl; ?></td>
                                                    <td  id="fdt"><?php echo $from; ?></td>
                                                    <td  id="tdt"><?php echo $to; ?></td>
                                                    <td><?php echo $tot; ?></td>
                                                    <td><?php echo $status; ?></td>
                                                    <td><?php echo $remark; ?></td>
                                                </tr>   <?php                                             
                                            }
                                        }
                                        ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!-- /# card -->
                        </div>
                        <!-- /# column -->
                    </div>
                    <!-- /# row -->                    
                </section>
            </div>
        </div>
    </div>

    <br>         
                    <br>
                    <div class="row">            
                        <h5>Taken Leaves</h5> 
                        <hr style="background-color:black; display: block; margin-top: 0.5em; margin-bottom: 1em; margin-left: auto; margin-right: auto; border-style: inset; border-width: 3px;">
                        <div class="col-md-4">
                            <div class="list-group" style="margin-left:30px; margin-right:30px;">
                                <a href="#" class="list-group-item visitor">
                                    <h3 class="pull-right">
                                     
                                    </h3>
                                    <?php
                                        $sql5="SELECT SUM(total_days) FROM leave_details WHERE Status = 1 AND Empid='".$_SESSION['empid']."' AND CL_id='CL1' AND ((YEAR(FromDate)) = (YEAR(curdate())) OR (YEAR(ToDate)) = (YEAR(curdate())))";
                                        $res5=mysqli_query($con,$sql5);
                                        while($row=mysqli_fetch_assoc($res5)) 
                                        {
                                            $tkn_leaves1=$row['SUM(total_days)']; 
                                            
                                            if(is_null($tkn_leaves1))
                                            {
                                                $tl1='00';
                                            }
                                            else
                                            {
                                                $str=(string)$tkn_leaves1;
                                                $rslt=(int)substr($str,-2);
                                                $rslt1=(int)substr($str,0,2);
                                                $rslt2=intval($rslt1);

                                                if($rslt==0)
                                                {
                                                    $tl1=$rslt2;
                                                }
                                                else 
                                                {
                                                    $tl1=$tkn_leaves1;
                                                }
                                                
                                            }
                                    ?>
                                    <hr style="background-color:black; display: block; margin-top: 0.4em; margin-bottom: 1em; margin-left: auto; margin-right: auto; border-style: inset; border-width: 1px;">
                                    <h4 class="list-group-item-heading count">
                                    <?php echo $tl1;}?></h4>
                                    <p class="list-group-item-text">
                                        Medical Leave</p>
                                        <hr style="background-color:black; display: block; margin-top: 0.4em; margin-bottom: 1em; margin-left: auto; margin-right: auto; border-style: inset; border-width: 1px;">
                                </a>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="list-group" style="margin-left:30px; margin-right:30px;">
                                <a href="#" class="list-group-item facebook-like">
                                    <h3 class="pull-right">
                                    
                                    </h3>
                                    <?php
                                        $sql7="SELECT SUM(total_days) FROM leave_details WHERE Status = 1 AND Empid='".$_SESSION['empid']."' AND CL_id='CL2' AND ((YEAR(FromDate)) = (YEAR(curdate())) OR (YEAR(ToDate)) = (YEAR(curdate())))";
                                        $res7=mysqli_query($con,$sql7);
                                        while($row=mysqli_fetch_assoc($res7)) 
                                        {
                                            $tkn_leaves3=$row['SUM(total_days)'];                     

                                            if(is_null($tkn_leaves3))
                                            {
                                                $tl3='00';
                                            }
                                            else
                                            {
                                                $str=(string)$tkn_leaves3;
                                                $rslt=(int)substr($str,-2);
                                                $rslt1=(int)substr($str,0,2);
                                                $rslt2=intval($rslt1);

                                                if($rslt==0)
                                                {
                                                    $tl3=$rslt2;
                                                }
                                                else 
                                                {
                                                    $tl3=$tkn_leaves3;
                                                }
                                            }
                                    ?>
                                    <hr style="background-color:black; display: block; margin-top: 0.4em; margin-bottom: 1em; margin-left: auto; margin-right: auto; border-style: inset; border-width: 1px;">
                                    <h4 class="list-group-item-heading count">
                                    <?php echo $tl3;}?></h4>
                                    <p class="list-group-item-text">
                                        Annual Leave</p>
                                        <hr style="background-color:black; display: block; margin-top: 0.4em; margin-bottom: 1em; margin-left: auto; margin-right: auto; border-style: inset; border-width: 1px;">
                                </a>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="list-group" style="margin-left:30px; margin-right:30px;">
                                <a href="#" class="list-group-item google-plus">
                                    <h3 class="pull-right">
                                        
                                    </h3>
                                    <?php
                                        $sql6="SELECT SUM(total_days) FROM leave_details WHERE Status = 1 AND Empid='".$_SESSION['empid']."' AND CL_id='CL3' AND ((YEAR(FromDate)) = (YEAR(curdate())) OR (YEAR(ToDate)) = (YEAR(curdate())))";
                                        $res6=mysqli_query($con,$sql6);
                                        while($row=mysqli_fetch_assoc($res6)) 
                                        {
                                            $tkn_leaves2=$row['SUM(total_days)'];                     

                                            if(is_null($tkn_leaves2))
                                            {
                                                $tl2='00';
                                            }
                                            else
                                            {
                                                $str=(string)$tkn_leaves2;
                                                $rslt=(int)substr($str,-2);
                                                $rslt1=(int)substr($str,0,2);
                                                $rslt2=intval($rslt1);

                                                if($rslt==0)
                                                {
                                                    $tl2=$rslt2;
                                                }
                                                else 
                                                {
                                                    $tl2=$tkn_leaves2;
                                                }
                                            }
                                    ?>
                                    <hr style="background-color:black; display: block; margin-top: 0.4em; margin-bottom: 1em; margin-left: auto; margin-right: auto; border-style: inset; border-width: 1px;">
                                    <h4 class="list-group-item-heading count">
                                    <?php echo $tl2;}?></h4>
                                    <p class="list-group-item-text">
                                        Casual Leave</p>
                                    
                                        <hr style="background-color:black; display: block; margin-top: 0.4em; margin-bottom: 1em; margin-left: auto; margin-right: auto; border-style: inset; border-width: 1px;">
                                </a>  
                            </div>
                        </div>
                    </div>
                           
                    <div class="row">
                        <div class="col-md-4">
                            <div class="list-group" style="margin-left:30px; margin-right:30px;">
                                <a href="#" class="list-group-item twitter">
                                    <h3 class="pull-right">
                                       
                                    </h3>
                                    <?php
                                        $sql8="SELECT SUM(total_days) FROM leave_details WHERE Status = 1 AND Empid='".$_SESSION['empid']."' AND CL_id='CL4' AND ((YEAR(FromDate)) = (YEAR(curdate())) OR (YEAR(ToDate)) = (YEAR(curdate())))";
                                        $res8=mysqli_query($con,$sql8);
                                        while($row=mysqli_fetch_assoc($res8)) 
                                        {
                                            $tkn_leaves4=$row['SUM(total_days)'];   
                                            
                                            if(is_null($tkn_leaves4))
                                            {
                                                $tl4='00';
                                            }
                                            else
                                            {
                                                $str=(string)$tkn_leaves4;
                                                $rslt=(int)substr($str,-2);
                                                $rslt1=(int)substr($str,0,2);
                                                $rslt2=intval($rslt1);

                                                if($rslt==0)
                                                {
                                                    $tl4=$rslt2;
                                                }
                                                else 
                                                {
                                                    $tl4=$tkn_leaves4;
                                                }
                                            }
                                    ?>
                                    <hr style="background-color:black; display: block; margin-top: 0.4em; margin-bottom: 1em; margin-left: auto; margin-right: auto; border-style: inset; border-width: 1px;">
                                    <h4 class="list-group-item-heading count">
                                    <?php echo $tl4;}?></h4>
                                    <p class="list-group-item-text">
                                    Maternity Leave</p>
                                    <hr style="background-color:black; display: block; margin-top: 0.4em; margin-bottom: 1em; margin-left: auto; margin-right: auto; border-style: inset; border-width: 1px;">
                                </a>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="list-group" style="margin-left:30px; margin-right:30px;">
                                <a href="#" class="list-group-item twitter">
                                    <h3 class="pull-right">
                                       
                                    </h3>
                                    <?php
                                        $sql9="SELECT SUM(total_days) FROM leave_details WHERE Status = 1 AND Empid='".$_SESSION['empid']."' AND CL_id='CL5' AND ((YEAR(FromDate)) = (YEAR(curdate())) OR (YEAR(ToDate)) = (YEAR(curdate())))";
                                        $res9=mysqli_query($con,$sql9);
                                        while($row=mysqli_fetch_assoc($res9)) 
                                        {
                                            $tkn_leaves5=$row['SUM(total_days)'];   
                                            
                                            if(is_null($tkn_leaves5))
                                            {
                                                $tl5='00';
                                            }
                                            else
                                            {
                                                $str=(string)$tkn_leaves5;
                                                $rslt=(int)substr($str,-2);
                                                $rslt1=(int)substr($str,0,2);
                                                $rslt2=intval($rslt1);

                                                if($rslt==0)
                                                {
                                                    $tl5=$rslt2;
                                                }
                                                else 
                                                {
                                                    $tl5=$tkn_leaves5;
                                                }
                                            }
                                    ?>
                                    <hr style="background-color:black; display: block; margin-top: 0.4em; margin-bottom: 1em; margin-left: auto; margin-right: auto; border-style: inset; border-width: 1px;">
                                    <h4 class="list-group-item-heading count">
                                    <?php echo $tl5;}?></h4>
                                    <p class="list-group-item-text">
                                    Duty Leave</p>
                                    <hr style="background-color:black; display: block; margin-top: 0.4em; margin-bottom: 1em; margin-left: auto; margin-right: auto; border-style: inset; border-width: 1px;">
                                </a>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="list-group" style="margin-left:30px; margin-right:30px;">
                                <a href="#" class="list-group-item twitter">
                                    <h3 class="pull-right">
                                       
                                    </h3>
                                    <?php
                                        $sql10="SELECT SUM(nopay_days) FROM leave_details WHERE Status = 2 AND Empid='".$_SESSION['empid']."' AND nopay=1 AND ((YEAR(FromDate)) = (YEAR(curdate())) OR (YEAR(ToDate)) = (YEAR(curdate())))";
                                        $res10=mysqli_query($con,$sql10);
                                        while($row=mysqli_fetch_assoc($res10)) 
                                        {
                                            $tkn_leaves6=$row['SUM(nopay_days)'];   
                                            
                                            if(is_null($tkn_leaves6))
                                            {
                                                $tl6='00';
                                            }
                                            else
                                            {
                                                $str=(string)$tkn_leaves6;
                                                $rslt=(int)substr($str,-2);
                                                $rslt1=(int)substr($str,0,2);
                                                $rslt2=intval($rslt1);

                                                if($rslt==0)
                                                {
                                                    $tl6=$rslt2;
                                                }
                                                else 
                                                {
                                                    $tl6=$tkn_leaves6;
                                                }
                                            }
                                    ?>
                                    <hr style="background-color:black; display: block; margin-top: 0.4em; margin-bottom: 1em; margin-left: auto; margin-right: auto; border-style: inset; border-width: 1px;">                                   
                                    <h4 class="list-group-item-heading count">
                                    <?php echo $tl6;}?> </h4>
                                    <p class="list-group-item-text">
                                    No Pay</p>
                                    <hr style="background-color:black; display: block; margin-top: 0.4em; margin-bottom: 1em; margin-left: auto; margin-right: auto; border-style: inset; border-width: 1px;">
                                </a>
                            </div>
                        </div>                       
                    </div>
                    <!-- /# row -->
                </section>
            </div>
        </div>
    </div>

<br>

    <!-- jquery vendor -->
    <script src="js/lib/jquery.min.js"></script>
    <script src="js/lib/jquery.nanoscroller.min.js"></script>
    <!-- nano scroller -->
    <script src="js/lib/menubar/sidebar.js"></script>
    <script src="js/lib/preloader/pace.min.js"></script>
    <!-- sidebar -->

    <script src="js/lib/bootstrap.min.js"></script>
    <script src="js/scripts.js"></script>
    <!-- bootstrap -->

    <script src="js/lib/calendar-2/moment.latest.min.js"></script>
    <script src="js/lib/calendar-2/pignose.calendar.min.js"></script>
    <script src="js/lib/calendar-2/pignose.init.js"></script>


    <script src="js/lib/weather/jquery.simpleWeather.min.js"></script>
    <script src="js/lib/weather/weather-init.js"></script>
    <script src="js/lib/circle-progress/circle-progress.min.js"></script>
    <script src="js/lib/circle-progress/circle-progress-init.js"></script>
    <script src="js/lib/chartist/chartist.min.js"></script>
    <script src="js/lib/sparklinechart/jquery.sparkline.min.js"></script>
    <script src="js/lib/sparklinechart/sparkline.init.js"></script>
    <script src="js/lib/owl-carousel/owl.carousel.min.js"></script>
    <script src="js/lib/owl-carousel/owl.carousel-init.js"></script>
    <!-- scripit init-->
    <script src="js/dashboard2.js"></script>

    <script src="js/lib/data-table/datatables.min.js"></script>
    <script src="js/lib/data-table/dataTables.buttons.min.js"></script>
    <script src="js/lib/data-table/buttons.flash.min.js"></script>
    <script src="js/lib/data-table/jszip.min.js"></script>
    <script src="js/lib/data-table/pdfmake.min.js"></script>
    <script src="js/lib/data-table/vfs_fonts.js"></script>
    <script src="js/lib/data-table/buttons.html5.min.js"></script>
    <script src="js/lib/data-table/buttons.print.min.js"></script>
    <script src="js/lib/data-table/datatables-init.js"></script>

    <script src="./js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.0.2/dist/chart.min.js"></script>    
    

    <script src="js/lib/calendar-2/moment.latest.min.js"></script>
    <!-- scripit init-->
    <script src="js/lib/calendar-2/semantic.ui.min.js"></script>
    <!-- scripit init-->
    <script src="js/lib/calendar-2/prism.min.js"></script>
    <!-- scripit init-->
    <script src="js/lib/calendar-2/pignose.calendar.min.js"></script>
    <!-- scripit init-->
    <script src="js/lib/calendar-2/pignose.init.js"></script>
    <!-- scripit init-->
    <script src="js/lib/bootstrap.min.js"></script><script src="js/scripts.js"></script>
    <!-- scripit init-->

<!-- Popup -->

<script src="js/bootstrap.bundle.js"></script>
         
         
         <script>
        let popup = document.getElementById("popup");
        
        function openPopup(){
            popup.classList.add("open-popup");
        }

        function closePopup(){
            popup.classList.remove("open-popup");
        }

    </script>


</body>

</html>

<?php 
}else{
     header("Location: login.php");
     exit();
}
?>