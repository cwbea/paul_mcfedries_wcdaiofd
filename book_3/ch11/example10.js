let myVariable = 42;
const PI = Math.PI;
function areaOfCircle(radius) {
    return PI * Math.pow(radius, 2);
}

export { myVariable as yourVariable, PI, areaOfCircle };

export function ouncesToGrams(oz) {
    return oz * 28.3495;
}

const date = new Date();
const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
export default days[date.getDay()];

