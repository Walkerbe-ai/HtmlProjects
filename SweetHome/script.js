// let user_name;

// Типы данных

// Число
// 12 12.4 infinity NaN

// let user_age = 18;

// Строка 

// `Мне ${user_age} лет!`

// user_name = "Аким";

//Boolean - дефолтный bool  - true, false

//BigInt - большое число и в конце n будет

// null - пустое 

// undefined - не задано

// Объект

// Символ
 
// Оператор typeof (2-функция)

// typeof user_name;
// typeof(user_age);

//Всплывающие окна

// alert(`Мне ${user_age} лет!`); //  инфо окно с сообщением переданным в качестве параметра  
// let user_surname = prompt("Укажите свою фамилию:"); // инфо окно с полем для ввода значений
// confirm();

// console.log(user_surname);

// console.log(1+2);
// console.log(5-3);
// console.log(3*4);
// console.log(6/4);
// console.log(5%2);

// console.log(5 -= 2);
// console.log(5 += 2);
// console.log(5 *= 2);
// console.log(5 /= 2);

// console.log(5<=2);
// console.log(5>=2);
// console.log(5==2); // сравнивает значения с неявным преобразованием к единному типу
// console.log(5===2); // сначала типы данных потом проверяются значения

// логические операторы ! & | 

// тернарные операторы 

// a = 18;

//  let check = a<=user_age?true:false;

// console.log(check);

// if(check){
//     console.log("Доступ разрешен!");
// }
// else{
//     console.log("Доступ запрещен!");
// }

// switch(a){
//     case 18:
//         console.log("Situation 1");
//         break;
//     case 20:
//         console.log("Situation 2");
//         break;
//     default:
//         console.log("Situation 3");
// }

// Number(prompt()) // преобразовать число

// Используя функции prompt, console.log,мат.операторы, 
// конструкцию switch реализовать калькулятор с выбором операции и вывод в консоль


// let operator1 = Number(prompt("Укажите первое число:")); 
// let operator2 = Number(prompt("Укажите второе число:"));
// let operator3 = prompt("Укажите операцию +,-,*,/ :");  

// switch(operator3){
//     case "+":
//         console.log(`${operator1}+${operator2}`);
//         break;
//     case "-":
//         console.log(operator1-operator2);
//         break;
//     case "*":
//         console.log(operator1*operator2);
//         break;
//     default:
//         console.log(operator1/operator2);
// }

// Циклы while,  do while, for, foreach

// while(!check){
//     console.log(1);
// }

// do{
//     console.log(1);
// }while(!check)

// for(let i = 0; i<a; i++){
//     console.log(i);
// }

// Функции 

// function sayHello(name_friend='Somebody'){
//     console.log("Hello my friend, " + name_friend);
//     return;
// }

// sayHello(prompt());
// sayHello();

// Массивы

// let fruit = [[1,2,3],"qwe", true]

// let fruit = ["Apple", "Pineapple", "Orange"]

// alert(fruit[2])

// alert(fruit.length)

// удаление 

// console.log(fruit.pop()); // последний
// console.log(fruit.shift()); //удалить нулевой эл

// добавление

// fruit.push("Pineapple", "Orange") // конец
// fruit.unshift() // добавить вначале 

// console.log(fruit);

// fruit.sort()

// console.log(fruit.join());

// let arr2 = [[1,2], [3,4]]

// console.log(arr2[0][0]);




// let arr = [];
// for(let i =0; i < 10; i++){
//   arr.push(Math.floor(Math.random() * (6 - 1 + 1)) + 1);
// }
// console.log(arr);
// let isLockOpen = false;
// for (let i = 0; i < 8; i++) 
// {
//   if (arr[i] == arr[i+1] && arr[i] == arr[i+2]) 
//   {
//     isLockOpen = true;
//     break;

//   }
// }
// console.log("Откроется ли замок:", isLockOpen);

// function buttonClick() {
// 	document.getElementById('square').style.background = 'blue';
// }

// function buttonClick() {
//   if(document.getElementById('square').style.backgroundColor == 'blue'){

//   document.getElementById('square').style.backgroundColor = 'orange';

//   }else{
//   document.getElementById('square').style.backgroundColor = 'blue';}
// }

// function buttonClick1() {
//   if(document.getElementById('btn').value == 'Скрыть квадрат'){
//     document.getElementById('square1').style.opacity = 0;
//     document.getElementById('btn').value = 'Вернуть квадрат';
//   }
//   else{
//     document.getElementById('square1').style.opacity = 100;
//     document.getElementById('btn').value = 'Скрыть квадрат';
//   }
  
// }

// function buttonClick2(event) {
//   document.getElementById('square2').style.backgroundColor = 'red';
//   document.getElementById('square3').style.backgroundColor = 'red';
//   document.getElementById('square4').style.backgroundColor = 'red';
//   document.getElementById('square5').style.backgroundColor = 'red';
//   if(document.getElementById(event.target.id).style.backgroundColor == 'red'){
//     document.getElementById(event.target.id).style.backgroundColor = 'green';
//   }
//   else document.getElementById(event.target.id).style.backgroundColor = 'red';
// }


// function buttonClick3() {
//   let i = document.getElementById('input');
//   let i1 = document.getElementById('input1');
//   if(isNaN(i.value)){
//     i1.value = 'ошибка'
//   }
//   else i1.value = i.value * i.value;;
// }

// // Кулькуль
// let oper;
// let num1 = 0;
// let num2 = 0;
// let a=true;
// let b = true;
// function buttonClick4(event) {
//   let i1 = document.getElementById('output');
//   let btnvalue = document.getElementById(event.target.id); 
//   if(i1.value == '0'){
//     i1.value = null;  
//   }
//   if(btnvalue.textContent == '.' )
//   {
//     if(a){
//       i1.value += ".";
//     }
//     a = false;
//   }
//   else i1.value += btnvalue.textContent;
//   // console.log(i1.value)
//   if(oper != null){
//     if(i1.value.length >8){
//       i1.value = i1.value.slice(0, i1.value.length-1);
//     }
//     if(btnvalue.textContent == '.' )
//     {
//       if(b){
//         i1.value += ".";
//       }
//       b = false;
//     }
//     num2 = i1.value;
//   }
//   else{
//     if(i1.value.length >8){
//       i1.value = i1.value.slice(0, i1.value.length-1);
//     }
//     num1 =i1.value;
    
//     // console.log("первое число=" + num1)
//   }
// }
// function result() {
//   let i1 = document.getElementById('output');
//   if(i1.value.indexOf('.')== -1){
//     a = true;
//   }
//   switch (oper.id){
//     case "÷":
//       i1.value = num1 / num2;
//       num1 = 0;
//       num2 = 0;
//       oper = null; 
//       break; 
//     case "х":
//       i1.value = num1 * num2;
//       num1 = 0;
//       num2 = 0;
//       oper = null; 
//       break;
//     case "-":
//       i1.value = num1 - num2;
//       num1 = 0;
//       num2 = 0;
//       oper = null; 
//       break;
//     case "+":
//       i1.value = Number(num1) + Number(num2);
//       num1 = 0;
//       num2 = 0;
//       oper = null;
//       break; 
//   }
  // console.log(i1.value.length);
  // if(i1.value.length > 8){
  //   i1.value = i1.value.slice(0, i1.value.length-6);
  // }
  // console.log(i1.value.length);
  
// }
// function buttonClick5(event) {
  // let i1 = document.getElementById('output');
  // num1 = i1.value;
  // i1.value = 0;
  // oper = document.getElementById(event.target.id);
  // console.log(oper.textContent)
  // console.log("второе число на знак=" + num2)
  // console.log("первое число на знак=" + num1) 
// }
/////////////////////////////////////


// function test()
// { let i1 = document.getElementById('fv');
//   let i2 = document.getElementById('fv1');
//   let i3 = document.getElementById('num');
//   let i4 = document.getElementById('res');
//   if(i1.checked){
//     i4.value=i3.value*i3.value*3.14; 
//   }
//   if(i2.checked){
//     i4.value = i3.value*i3.value;
//   }
//   if(!i2.checked && !i1.checked){
//     i4.value = 'Ошибка';
//   } 
// }
// function grant (obj) 
// { var k=0;
//   for (var i=0; i<=5; i++)
//   if ((obj.elements[i]).checked)
//     { k++}
//   obj.res.value=k
// }

