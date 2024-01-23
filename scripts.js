function modifyForm(id, firstname, lastname, email, departmentid,departmentname) {
    console.log("Calling modifyForm with:", id, firstname, lastname, email, departmentid);

    document.getElementById('employee-id').value = id;
    document.getElementById('first-name').value = firstname;
    document.getElementById('last-name').value = lastname;
    document.getElementById('email').value = email;

  document.getElementById('department').value =departmentid ;
  document.getElementById('department').Text = departmentname;

 
}


/*<label for="employee-id">Employee ID:</label>
<input type="text" id="employee-id" name="employee-id" readonly>

<label for="first-name">First Name:</label>
<input type="text" id="first-name" name="first-name" placeholder="Enter first name">

<label for="last-name">Last Name:</label>
<input type="text" id="last-name" name="last-name" placeholder="Enter last name">

<label for="email">Email:</label>
<input type="email" id="email" name="email" placeholder="Enter email">*/
