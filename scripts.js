function modifyForm(id, firstname, lastname, email, departmentid, position) {
  console.log("appel modifyForm with:", id, firstname, lastname, email, departmentid, position);

  document.getElementById('employee-id').value = id;
  document.getElementById('first-name').value = firstname;
  document.getElementById('last-name').value = lastname;
  document.getElementById('email').value = email;
  document.getElementById('department').value = departmentid;
  document.getElementById('position').value = position;
}
function modifyForm2(id, department) {
  console.log("appel modifyForm with:", id, department);

  document.getElementById('departement-id').value = id;
  
  document.getElementById('department').value = department;

}
function modifyForm3(id, nom,salaire,date) {
  console.log("appel modifyForm with:", id);

  document.getElementById('salary-id').value = id;
  
  document.getElementById('Employe').value = nom;
  document.getElementById('salaire').value = salaire;
  document.getElementById('date').value = date;


}