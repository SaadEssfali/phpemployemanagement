function modifyForm(id, firstname, lastname, email, departmentid, position) {
  console.log("appel modifyForm with:", id, firstname, lastname, email, departmentid, position);

  document.getElementById('employee-id').value = id;
  document.getElementById('first-name').value = firstname;
  document.getElementById('last-name').value = lastname;
  document.getElementById('email').value = email;
  document.getElementById('department').value = departmentid;
  document.getElementById('position').value = position;
}
