<!-- eslint-disable prettier/prettier -->
<template>
  <div class="product">
    <div class="head">
      <breadcrumb :pieces="pieces" />
    </div>
    <div class="content">
      <div class="wrapper-left-content">
        <div class="content-title">
          <h1>{{ currentProduct.title }}</h1>
        </div>
        <div
          class="product-add__buttons-wrapper product-add__buttons-wrapper--mob"
        >
          <button
            class="add-to-basket__btn"
            @click="
              addToBasket()
              click_add_order()
            "
          >
            Добавить в заказ
          </button>
          <button
            class="add-to-basket__btn add-to-basket__btn--sample"
            @click="
              addToBasket(sample)
              click_add_order_sample()
            "
          >
            Заказать образец
          </button>
          <button
            class="add-to-basket__btn add-to-basket__btn--sample"
            @click="
              openFeedbackModal(
                'feedback-product',
                currentProduct.title,
                'true'
              )
            "
          >
            Задать вопрос
          </button>
        </div>
        <div class="information">
          <div v-if="currentProduct.formula" class="item-information">
            <div class="information-title">Химическое название</div>
            {{ currentProduct.formula }}
          </div>
          <div v-if="currentProduct.casNumber" class="item-information">
            <div class="information-title">CAS</div>
            {{ currentProduct.casNumber }}
          </div>
          <div v-show="currentProduct.manufacturer" class="item-information">
            <div class="information-title">Производитель</div>
            {{ currentProduct.manufacturer }}
          </div>
          <!--          <div class="item-information">-->
          <!--             <div class="information-title">-->
          <!--               Упаковка-->
          <!--            </div>-->
          <!--            <ul>-->
          <!--              <li v-for="(tara, index) in currentProduct.packing" :key="index">-->
          <!--                {{tara.title}} <span>({{tara.count}})</span>-->
          <!--              </li>-->
          <!--            </ul>-->
          <!--          </div>-->
        </div>
        <div class="description" v-html="currentProduct.description"></div>

        <!-- <div v-if="currentProduct.coFormulation && currentProduct.coFormulation.length" class="content-title">-->
        <!-- Используются в совместной рецептуре-->
        <!-- </div>-->
        <!-- <div v-if="currentProduct.coFormulation && currentProduct.coFormulation.length" class="coFormulation">-->
        <!-- <div class="formulation-button left"-->
        <!-- :class="{'active':classActiveLeftFlag}"-->
        <!-- v-touch:start="toutchLeft"-->
        <!-- v-touch:end="clearScrollInterval"-->
        <!-- @mousedown="scrollIntervalStart('left')"-->
        <!-- @mouseup="clearScrollInterval()"-->
        <!-- ></div>-->
        <!-- <div class="formulation-wrapper" ref="formulationWrapper">-->
        <!-- <div class="formulation-container"-->
        <!-- v-touch:moving="touchSroll"-->
        <!-- v-touch:start="touchHandler"-->
        <!-- ref="formulationContainer">-->
        <!-- <div class="formulation-item" v-for="(product, index) in currentProduct.coFormulation" :key="index">-->
        <!-- <div class="formulation-title">{{product.category}}</div>-->
        <!-- <div class="formulation-name">{{product.title}}</div>-->
        <!-- </div>-->
        <!-- </div>-->
        <!-- </div >-->
        <!-- <div class="formulation-button right"-->
        <!-- :class="{'active':classActiveRightFlag}"-->
        <!-- v-touch:start="toutchRight"-->
        <!-- v-touch:end="clearScrollInterval"-->
        <!-- @mousedown="scrollIntervalStart('right')"-->
        <!-- @mouseup="clearScrollInterval()"></div>-->
        <!--</div>-->

        <div class="prod_info_top">
          <div class="prod_info_top_item">
            <div class="prod_info_top_item_head">Способы оплаты</div>
            <div class="prod_info_top_item_text">
              Безналичный расчет между юридическими лицами: выставление счета на
              оплату.<br /><br />Дистанционные розничные продажи не
              осуществляются.
            </div>
          </div>
          <div class="prod_info_top_item">
            <div class="prod_info_top_item_head">Способы доставки</div>
            <div class="prod_info_top_item_text">
              Доставка автотранспортом или железнодорожным транспортом по России
              и в близлежащие страны.<br /><br />
              Самовывоз со складов ГК ЕТС в РФ, Беларуси, Казахстане,
              Узбекистане.
            </div>
          </div>
          <div class="prod_info_top_item">
            <div class="prod_info_top_item_head">Продажа товара</div>
            <div class="prod_info_top_item_text">
              <b>Минимальный объём заказа:</b><br />
              мешок / канистра / куб / бочка<br /><br /><b
                >Минимальная сумма заказа:</b
              ><br />
              50 000 рублей.<br /><br /><b>Наличие и стоимость:</b><br />
              <span
                class="knpka"
                @click="
                  openFeedbackModal(
                    'feedback-product',
                    currentProduct.title,
                    'true'
                  )
                "
                >По запросу.</span
              >
            </div>
          </div>
          <div class="prod_info_top_item">
            <div class="prod_info_top_item_head">График работы</div>
            <div class="prod_info_top_item_text">
              Пн-Пт: 09:00 - 18:00<br /><br />Сб-Вс: выходные дни
            </div>
          </div>
        </div>
      </div>
      <div class="wrapper-right-content">
        <div class="product-add__buttons-wrapper">
          <button
            class="add-to-basket__btn"
            @click="
              addToBasket()
              click_add_order()
            "
          >
            Добавить в заказ
          </button>
          <button
            class="add-to-basket__btn add-to-basket__btn--sample"
            @click="
              addToBasket(sample)
              click_add_order_sample()
            "
          >
            Заказать образец
          </button>
          <button
            class="add-to-basket__btn add-to-basket__btn--sample"
            @click="
              openFeedbackModal(
                'feedback-product',
                currentProduct.title,
                'true'
              )
            "
          >
            Задать вопрос
          </button>
        </div>
        <div class="wrapper-right-content__feedback">
          <div
            v-if="currentProduct.manager && currentProduct.manager.length"
            class="feedback"
          >
            <div class="feedback__content-title">Связаться</div>
            <div
              v-for="(contact, index) in currentProduct.manager"
              :key="index"
              class="manager"
            >
              <div>
                <div class="manager-name">
                  {{ contact.name }}
                </div>
                <a :href="'tel:' + contact.phone" class="manager-phone">
                  {{ contact.phone }}
                  <span v-if="contact.phoneExt"
                    >{{ $t('CONTACTS_PHONE_EXT') }} {{ contact.phoneExt }}</span
                  >
                </a>
              </div>

              <div
                class="showcontacts"
                @click="isOpenContacts = !isOpenContacts"
              >
                {{ isOpenContacts ? '- Cкрыть' : '+ Показать' }} все контакты
              </div>
            </div>
          </div>

          <div
            v-if="$i18n.locale == 'ru'"
            :class="{ 'contacts--open': isOpenContacts }"
            class="contacts"
          >
            <ul>
              <li>
                Санкт-Петербург:
                <a :href="'tel:+7 (812) 389-55-55'" class="manager-phone"
                  >+7 (812) 389-55-55</a
                >
              </li>
              <li>
                Москва:
                <a :href="'tel:+7 (499) 649-14-14'" class="manager-phone"
                  >+7 (499) 649-14-14</a
                >
              </li>
              <li>
                Дзержинск:
                <a :href="'tel:+7 (831) 335-04-75'" class="manager-phone"
                  >+7 (831) 335-04-75</a
                >
              </li>
              <li>
                Казань:
                <a :href="'tel:+7 (843) 500-50-86'" class="manager-phone"
                  >+7 (843) 500-50-86</a
                >
              </li>
              <li>
                Екатеринбург:
                <a :href="'tel:+7 (343) 226-04-56'" class="manager-phone"
                  >+7 (343) 226-04-56</a
                >
              </li>
              <li>
                Новосибирск:
                <a :href="'tel:+7 (383) 383-29-42'" class="manager-phone"
                  >+7 (383) 383-29-42</a
                >
              </li>
              <li>
                Ростов-на-Дону:
                <a :href="'tel:+7 (863) 303-46-46'" class="manager-phone"
                  >+7 (863) 303-46-46</a
                >
              </li>
              <li>
                Минск:
                <a :href="'tel:+375 (17) 270-90-96'" class="manager-phone"
                  >+375 (17) 270-90-96</a
                >
              </li>
              <li>
                Алматы:
                <a :href="'tel:+7 (727) 346-66-14'" class="manager-phone"
                  >+7 (727) 346-66-14</a
                >
              </li>
              <!--li>Киев: <a :href="'tel:+380 (44) 502-50-00'" class="manager-phone">+380 (44) 502-50-00</a></li-->
              <li>
                Ташкент:
                <a :href="'tel:+998 (71) 205-81-83'" class="manager-phone"
                  >+998 (71) 205-81-83</a
                >
              </li>
            </ul>
          </div>
        </div>
        <div class="wrapper-right-content__spheres-documents">
          <div class="documents" v-if="currentProduct.files.length">
            <div class="information-title">Документы</div>
            <div class="authorized">
              <div
                v-for="(file, index) in currentProduct.files"
                :key="index"
                class="file"
              >
                <a :href="file.src" download target="_blank">
                  <img alt="download" src="../../assets/images/download.svg"
                /></a>
                <div class="name">
                  <a :href="file.src" download target="_blank">
                    {{ file.title }} </a
                  ><span class="size">({{ file.size }})</span>
                </div>
              </div>
            </div>
            <!--div v-show="!getToken" class="not-authorized">
              Часть документов скрыта. Доступ ко всем документам имеют
              только авторизованные пользователи, поэтому Вам необходимо
              <nuxt-link to="/registration?tab=authorization">
                <span>Войти</span>
              </nuxt-link>
              в личный кабинет или
              <nuxt-link to="/registration"><span>Зарегистрироваться</span></nuxt-link>
              .
            </div-->
          </div>
          <div v-if="currentProduct.spheres.length" class="product__spheres">
            <div class="information-title">Сфера применения</div>
            <div class="product-spheres">
              <span v-for="item in spheresLinks" :key="item.id">
                <nuxt-link :to="item.url" class="product-spheres__link">{{
                  item.title
                }}</nuxt-link>
              </span>
            </div>
          </div>
        </div>
        <!--<form-feedback :product-name="currentProduct.title" />-->
      </div>
      <div class="clear"></div>
    </div>
  </div>
</template>
<script src="./product-content.js"></script>
<style lang="scss" src="./product-content.scss"></style>
