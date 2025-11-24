<?php

        $conn =  mysqli_connect("localhost","root","", "SchoolManagemetSystem");
        if (!$conn) {
            die("Not connected<br>".mysqli_connect_error());
        }
        // echo "Succefully connected<br>";

        // $createDBSQL = "create database web2final";

        // if(mysqli_query($conn, $createDBSQL)){
        //     echo "db created";
        // }else
        //     echo "db not created";
            
//admin table
        // $createAdminTblSQL = "create table admins(
        //                     id int(20) unsigned auto_increment primary key,
        //                     name varchar(20) not null,
        //                     email varchar(60),
        //                     password varchar(60) not null
        //  );";

        // if(mysqli_query($conn, $createAdminTblSQL)){
        //     echo "table created";
        // }else
        //     echo "table not created";



//student table
        // $createStudentTblSQL = "create table students(
        //                     id int(20) unsigned primary key,
        //                     name varchar(20) not null,
        //                     email varchar(60),
        //                     password varchar(60) not null
        //  );";

        // if(mysqli_query($conn, $createStudentTblSQL)){
        //     echo "table created";
        // }else
        //     echo "table not created";


// //Teacher table
//         $createTeacherTblSQL = "create table teachers(
//                             id int(20) unsigned primary key,
//                             name varchar(20) not null,
//                             email varchar(60),
//                             password varchar(60) not null
//          );";

//         if(mysqli_query($conn, $createTeacherTblSQL)){
//             echo "table created";
//         }else
//             echo "table not created";


        
//Courses table
        // $createCoursesTblSQL = "create table courses(
        //                     id int(20) unsigned auto_increment primary key,
        //                     name varchar(30) not null,
        //                     teacher_id int(20) unsigned references Teachers(id) on delete cascade on update cascade
        //  );";

        //  if(mysqli_query($conn, $createCoursesTblSQL)){
        //     echo "table created";
        // }else
        //    echo "table not created";



// //Grades table
        // $createGradesTblSQL = "create table grades(
        //                     students_id int(20) references students(id) on delete cascade on update cascade,
        //                     course_id   int(20) references courses(id) on delete cascade on update cascade,
        //                     grade varchar(5) not null
        //  );";

        //  if(mysqli_query($conn, $createGradesTblSQL)){
        //     echo "table created";
        // }else
        //    echo "table not created";

           
    
    
?>