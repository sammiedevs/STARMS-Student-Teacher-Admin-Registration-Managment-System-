<header class="header" style="position: fixed; z-index:1000; width: 100%; top:0;">
        <a href="adminhome.php" style="font-size: 25px;" ><b>Admin Dashboard</b></a>

        <div class="logout">
            <button onclick="window.location.href='logout.php'" type="button" class="log">Logout</button>
        </div>
    </header>
    
<style>
    .sidenav{
    background: #161041;
    border: 5px solid transparent;
    float: inline-start;
    margin-left: -5px;
    box-shadow: 10px 0 15px 0 rgb(0,0,0,0.2);
    border: 3px solid #161041;

}
</style>

    <aside>
        <ul class="sidenav" style="top: 0;">

            <li style="margin-top:70px;">
                <a href="admission.php">• Admission</a>
            </li>

            <li>
                <a href="view_admin.php">• View Admin List</a>
            </li>

            <li>
                <a href="add_student.php">• Add Student</a>
            </li>

            <li>
                <a href="view_student.php">• View Student List</a>
            </li>

            <li>
                <a href="admin_add_teacher.php">• Add Teacher</a>
            </li>

            <li>
                <a href="view_teacher.php">• View Teacher List</a>
            </li>

            <li>
                <a href="add_course.php">• Add Course</a>
            </li>

            <li>
                <a href="view_course.php">• View Course</a>
            </li>

        </ul>
    </aside>