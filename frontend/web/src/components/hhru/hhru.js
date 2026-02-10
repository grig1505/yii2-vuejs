//import _ from "lodash"
import axios from "axios"
import progressbar from '../progress-bar/progress-bar.vue'
export default {
  name: "hhru",
  components: {
    progressbar,
  },
  data() {
    return {
      vac: [],
      isActive: false,
    }
  },
  computed: {
    groups() {
      return this.vac.reduce((carry, current) => {
        //Метод reduce() применяет функцию reducer к каждому элементу массива (слева-направо), возвращая одно результирующее значение.
        //Метод hasOwnProperty () возвращает логическое значение, указывающее, содержит ли объект указанное свойство. 
        //Статический метод Array.isArray() проверяет, является ли переданный аргумент массивом. Возвращает true, если является, и false — если нет.
        //Метод Object.assign () используется для копирования значений всех собственных перечисляемых свойств из одного или более исходных объектов в целевой объект. После копирования он возвращает целевой объект. 
        //Метод push () добавляет один или более элементов в конец массива и возвращает новую длину массива.
        if (carry.hasOwnProperty(current.area.name) && Array.isArray(carry[current.area.name])) {
          carry[current.area.name].push(current)
        } else {
          Object.assign(carry, { [current.area.name]: [current] })
        }
        return carry
      }, {})
    },
  },
  methods: {
    mouseover: function() {
      event.target.style.color = '#000'

    },
    mouseleave: function() {
      event.target.style.color = '#005da3'
    },
  },
  mounted() {
    axios
      .get("https://api.hh.ru/vacancies?employer_id=3015440&per_page=40", { useCache: true })
      .then(response => (this.vac = response.data.items))
    //this.$refs.myDiv = this.vac  
  },
  created() {
  },
}