<template>
  <div>
    <table class="basket-table" v-if="showHideForm">
      <thead>
      <tr>
        <td>ID</td>
        <td>Наименование</td>
        <td>Объем поставки</td>
        <td>Удалить</td>
      </tr>
      </thead>
      <tbody>
      <tr v-for="(item, index) in items" :key="index">
        <td>{{ item.id }}</td>
        <td> 
        <nuxt-link :to="localePath({name: 'productName',params: { productName: $urlRusLat(item.title) + '-' + item.id }})">
          {{ item.title }}
        </nuxt-link>
          </td>
        <td>
        <!--input :ref="`count-${index}`" :class="{'sample-input' : item.type}" :readonly="true ? item.type : false" :value="item.type ? item.type : basketFormData.type"
        placeholder="Введите требуемое кол-во в кг" type="text"-->
        <div :class="{'sample-input' : item.type}" v-show="item.type ? item.type : ''">{{item.type}}</div>
        <input
             :ref="`count-${index}`"
              v-show="!item.type"
              v-model="sc[index]"
              placeholder="Введите требуемое кол-во в кг"
              type="text">
        </td>  
        <td>
          <button class="basket-list-item__action-remove" @click="removeProduct(index)">X</button>
        </td>
      </tr>
      </tbody>
    </table>
  <p>
    <ul class="ulzak">
      <li>Мы не осуществляем дистанционные продажи. </li>
      <li>Способ оплаты: безналичный расчет (выставление счета на оплату).</li>
      <li>Работаем только с юридическими лицами.</li>
      <li>Минимальный объем заказа: от упаковки.</li>
    </ul>
    </p>  
    <div class="wrapper-form">
      <div class="form-wrap">
        <div class="form" v-if="showHideForm">
          <div class="basket-table__form-block">
            <div class="item-form">
              <div class="item-form-title">{{ $t('FEEDBACK_NAME') }}</div>
              <input
                  v-model="basketFormData.name"
                  :class="{'error': validation.hasError('basketFormData.name')}"
                  autocomplete="name"
                  type="text"
              >
            </div>
            <div class="item-form">
              <div class="item-form-title">{{ $t('FEEDBACK_INN') }}</div>
              <input
                  v-model="basketFormData.company"
                  :class="{'error': validation.hasError('basketFormData.company')}"
                  type="text"
              >
            </div>
            <div class="item-form">
              <div class="item-form-title">{{ $t('ACCOUNT_PAGE_PERSONAL_TITLE_CITY') }}</div>
              <input
                  v-model="basketFormData.city"
                  :class="{'error': validation.hasError('basketFormData.city')}"
                  type="text"
              >
            </div>
            <div class="item-form">
              <div class="item-form-title">{{ $t('FEEDBACK_CLOSEST_OFFICE') }}</div>
              <select 
              v-model="basketFormData.office" 
              :class="{'error': validation.hasError('basketFormData.office')}">
                <option  disabled value="">Выберите...</option>
                <option v-for="office in $t('OFFICES', { returnObjects: true })" :key="office">{{ office }}</option>
              </select>
            </div>
            <div class="item-form">
              <div class="item-form-title">{{ $t('FEEDBACK_PHONE') }}</div>
              <input
                  v-model="basketFormData.phone"
                  v-mask="phoneMask"
                  :class="{'error': validation.hasError('basketFormData.phone')}"
                  autocomplete="tel"
                  placeholder="+7 (999) 999-00-00"
                  type="tel"
                  @input="changeMask()"
              >
            </div>
            <div class="item-form">
              <div class="item-form-title">{{ $t('FEEDBACK_EMAIL') }}</div>
              <input
                  v-model="basketFormData.email"
                  :class="{'error': validation.hasError('basketFormData.email')}"
                  autocomplete="email"
                  placeholder="example@gmail.com"
                  type="email"
              >
            </div>
          </div>
          <button
              class="button-send-form"
              @click="sendForm($event)"
          >Оформить предварительный заказ
          </button>
        </div>
        <div v-if="showMessageFlag" class="message-wrapper">
          <div class="message">
            <div class="message-tooltip">
              <p class="text">{{ message.text }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import SimpleVueValidation from 'simple-vue-validator'

const Validator = SimpleVueValidation.Validator

export default {
  props: {
    items: {
      type: Array,
      default: () => [],
    },
  },
  data() {
    return {
      message: {title: '', text: ''},
      showMessageFlag: false,
      showHideForm: true,
      phoneMask: '+#(###)###-##-##',
      sc: [],
      basketFormData: {
        nazvanie_zayvki: '',
        name: '',
        company: '',
        city: '',
        office: '',//this.$t('OFFICES.0')
        phone: '',
        message: '',
        email: '',
        type: true,
      },
    }
  },
  validators: {
    "basketFormData.name": function(value) {
      return Validator.value(value)
        .required(this.$t('REGISTRATION_FORM_ERROR_NAME_REQUIRED'))
        //.regex('^[-а-яА-яa-zA-z\\s]+$', this.$t('REGISTRATION_FORM_ERROR_NAME_REGEX'))
        .lengthBetween(2, 100, this.$t('REGISTRATION_FORM_ERROR_NAME_LENGTH'))
    },
    "basketFormData.company": function(value) {
      return Validator.value(value)
        .required(this.$t('REGISTRATION_FORM_ERROR_COMPANY_REQUIRED'))
        .lengthBetween(9, 15, this.$t('REGISTRATION_FORM_ERROR_COMPANY_LENGTH'))
    },
    "basketFormData.office": function(value) { 
      return Validator.value(value)
        .required(this.$t('REGISTRATION_FORM_ERROR_OFFICE_REQUIRED'))
        .lengthBetween(2, 500, this.$t('REGISTRATION_FORM_ERROR_OFFICE_LENGTH'))
    },
    "basketFormData.phone": function(value) {
      return Validator.value(value)
        .required(this.$t('REGISTRATION_FORM_ERROR_PHONE_REGEX'))
        .lengthBetween(16, 18, this.$t('REGISTRATION_FORM_ERROR_PHONE_LENGTH'))
    },
    "basketFormData.email": function(value) {
      return Validator.value(value)
        .required(this.$t('REGISTRATION_FORM_ERROR_EMAIL_REQUIRED'))
        .regex('^([a-z0-9_-]+\\.)*[a-z0-9_-]+@[a-z0-9_-]+(\\.[a-z0-9_-]+)*\\.[a-z]{2,}$', this.$t('REGISTRATION_FORM_ERROR_EMAIL_REGEX'))
    },
    "basketFormData.city": function(value) {
      return Validator.value(value).required()
    },
    /* "basketFormData.type": function(value) {
      return Validator.value(value).required()
    }, */
  },
  /*computed: {
    countTovar(index){
      if(this.type){
        return this.type
      }else{
        return this.sc[index]
      }
    },
  },  */ 
  methods: {
    reloadPage() {
      setTimeout(()=>{
        window.location.href = '/'
        //window.location.reload()
        //1,5сек
      },1500)   
    },
    sendForm(event){
      //Блокируем кнопку
      this.showMessageFlag = false
      let button = event.currentTarget.classList
      button.add('stopPointer')
      let productsList = this.items.map((item, i) => {
        //console.log(`${this.$refs[`count-${i}`][0].value}`)
        //return [`${item.title} - ${this.$refs[`count-${i}`][0].value} кг`]
        //console.log([`${item.title} - ${item.type?item.type: i+'кг' } `])
        return [`${item.title} - ${item.type?item.type: this.$refs[`count-${i}`][0].value +'кг' } `]
      })

      this.$validate().then((success) => {
        if (success) {
          var sendData = new FormData
          sendData.append('subject', 'Заказ товаров')
          sendData.append('nazvanie_zayvki', 'Заказ товаров')
          sendData.append('message', '<br>Оформление заказа:<br>' + productsList.join('<br>'))
          sendData.append('name', this.basketFormData.name)
          sendData.append('company', this.basketFormData.company)
          sendData.append('office', this.basketFormData.office)
          sendData.append('phone', this.basketFormData.phone.replace(/[^0-9]/g, ''))
          sendData.append('city', this.basketFormData.city)
          sendData.append('email', this.basketFormData.email)
          sendData.append('category_id', 1)
          sendData.append('departament_id', 1)
          this.$axios.$post('/feedback', sendData).then((data) => {
            this.message = {
              text: 'Заказ оформлен',
            }
            this.showMessageFlag = true
            this.showHideForm = false
            this.basketFormData.name = ''
            this.basketFormData.email = ''
            this.basketFormData.city = ''         
            button.remove('stopPointer')
            localStorage.removeItem('basket')
            window.scrollTo(0, top)
            this.reloadPage()
            if (this.$metrika) this.$metrika.reachGoal('pre_order')

          }).catch((data) => {
            this.message = {
              text: data.message,
            }
            this.showMessageFlag = true
            button.remove('stopPointer')
          })
        } else {
          button.remove('stopPointer')
        }
      })
    },
    changeMask() {
      if (this.basketFormData.phone.length >= 16) this.phoneMask = '+#(###)###-##-##'
      if (this.basketFormData.phone.length === 17) this.phoneMask = '+##(###)###-##-##'
      if (this.basketFormData.phone.length >= 18) this.phoneMask = '+###(###)###-##-##'
    },
    removeProduct(productIndex) {
      this.$store.dispatch('basket/removeProductFromBasket', productIndex)
    },
  },


}
</script>

<style lang="scss">
@import '../form-feedback/form-feedback';
@import '../modals/application-modal-short/application-modal-short';

.basket__content {
  .wrapper-form {
    .form {
      .button-send-form {
        max-width: 330px;
        margin: 40px auto 0;
        color: #fff;
        text-transform: uppercase;
        font-weight: bold;
        background-color: #005392;
        @media screen and (max-width: 450px) {
          margin: 20px auto 0;
          max-width: 100%;
        }
      }
    }
  }
}
option[disabled], option[selected]::nth-of-type(1) {
  color:#949fab;
}

  .ulzak{
    color: #949fab;
  }
  
.basket-table {
  width: 100%;
  border-collapse: collapse;
  margin: 40px 0;

  @media screen and (max-width: 450px) {
    font-size: 14px;
  }

  thead {
    color: #005da3; 
    font-weight: bold;

    tr {
      td {
        @media screen and (max-width: 450px) {
          font-size: 11px;
        }
      }
    }

  }


  tbody {
    td {
      border-bottom: 1px solid #eeeeee;

      .sample-input {
        border-color: transparent;
        outline: none;
        cursor: none;
        padding: 5px 0;
      }

      &:first-child {
        font-size: 12px;
      }
    }
  }

  td {
    padding: 10px 5px;

    &:first-child {
      padding-left: 10px;
    }
  }

  input {
    width: 100%;
    border: 1px solid #2f3338;
    padding: 5px 10px;
  }

  button {
    background: none;
    border: none;
    padding: 10px;
    cursor: pointer;
    margin-left: 10px;
  }
}

.wrapper-form {
  padding-top: 30px !important;
}

.basket-table__form-block {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  @media screen and (max-width: 450px) {
    flex-direction: column;
  }

  .item-form {
    flex-basis: calc(100% / 2 - 12px);
    @media screen and (max-width: 450px) {
      flex-basis: 100%
    }
  }
}
</style>
