function ClickMenuButton() {
    console.log("Menu button clicked");
    const navBarbershop = document.querySelector('.nav_barbershop');
    navBarbershop.classList.toggle('clicked');
}
function CreateCalendar(){
    let calendarcontent = "";
    let x = 1;
    const calendar = document.getElementById("calendar_body");
    const currentDate = new Date();
    const currentMonth = currentDate.getMonth();
    const currentYear = currentDate.getFullYear();
    const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
    const firstDay = new Date(currentYear, currentMonth, 1).getDay();
    const lastDay = new Date(currentYear, currentMonth, daysInMonth).getDay();
    for(let i = 0; i < 5; i++){
        calendarcontent += "<tr>";
        for(let j = 0; j < 7; j++){
            if(x > daysInMonth || (i == 5 && lastDay < 6)){
                break;
            }
            if(i == 0 && j < firstDay){
                calendarcontent += "<td></td>";
                continue;
            }
            calendarcontent += "<td>" + x++ + "</td>";
        }
        calendarcontent += "</tr>";
    }
    calendar.innerHTML = calendarcontent;
}

