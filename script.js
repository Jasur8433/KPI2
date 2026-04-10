const monthsRu = [
  'январь',
  'февраль',
  'март',
  'апрель',
  'май',
  'июнь',
  'июль',
  'август',
  'сентябрь',
  'октябрь',
  'ноябрь',
  'декабрь'
];

const now = new Date();
const monthLabel = document.getElementById('monthLabel');

if (monthLabel) {
  monthLabel.textContent = `${monthsRu[now.getMonth()]} ${now.getFullYear()}`;
}
