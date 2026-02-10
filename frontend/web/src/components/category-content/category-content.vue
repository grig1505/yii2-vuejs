<!-- eslint-disable prettier/prettier -->
<template>
  <div class="category-content">
    <div class="head">
      <breadcrumb :pieces="crumbs"/>
    </div>
    <!--div v-for="(dp,index) in $nuxt.$store.state.catalog.departaments" :key="index"><pre>{{ dp.title }}</pre>
    </div-->
    <div class="content">
      <div class="wrapper-left-content">
        <div class="contenrt-title">
          <!--{{$t('CATALOG_CATEGORY_ABOUT_MATERIALS')}}-->
          <h1>{{ category.title }}</h1>
        </div>
        <!--div class="image"><img v-if="image" :src="'/catalog-bg/' + image" alt="image"></div-->
        <div v-if="typeof category.categories === 'object' && category.categories.length > 0"
             class="wrapper-categories nobrdr">
          <div
              v-for="cat in category.categories"
              :key="cat.id + 'cat'"
              class="wrapper-column-category wrapper-column-category--noborder">
            <div>  
           <span class="color-link">&#9658;</span>
           <nuxt-link :to="localePath({ name: 'catalog-categoryName', params: { categoryName: $urlRusLat(cat.url) + '-' + cat.id } })">
             {{ cat.title }}
            </nuxt-link>
          </div>
          </div>
        </div>
        <div v-else-if="typeof category.products === 'object' && category.products.length > 0"
             class="wrapper-categories">
          <div v-for="prod in category.products" :key="prod.id + 'prod'" class="wrapper-column-category">
            <nuxt-link :to="localePath({ name: 'productName', params: { productName: $urlRusLat(prod.title) + '-' + prod.id } })">
              {{ prod.title }}
            </nuxt-link>
            <div v-if="prod.casNumber" class="wrapper-column-category__cas-number">
              <p>CAS No.</p>
              <p>{{ prod.casNumber }}</p>
            </div>
            <img v-if="prod.image" :alt="prod.title" :src="`${myHostNameDomain}/data/ETS_WWW/files/images/${prod.image}`">
          </div>
        </div> 
        <div class="description" v-html="category.description"></div>
        <!--div class="image image-mobile"><img v-if="image" :src="'/catalog-bg/' + image" alt="image"></div-->
        <div class="description description-mobile" v-html="category.description"></div>
        <div v-if="category.files && category.files.length" class="documents">
          <div class="title">
            {{ $t('CATALOG_CATEGORY_DOCUMENTS') }}
          </div>
          <div class="files">
            <div v-for="(file,index) in category.files" :key="index" class="file">
              <a :href="file.src"> <img alt="download" src="../../assets/images/download.svg"></a>
              <div class="name"> {{ file.title }} <span class="size">({{ file.size }})</span></div>
            </div>
          </div>
        </div>
        <div v-if="$i18n.locale=='ru' && category.id == 2154">
            <blockquote class="feedback2">
            <blockquote class="contenrt-title">Связаться</blockquote>
            <blockquote class="fb2">

                <blockquote class="manager2">
                  <blockquote class="manager-name">
                    Беликов Евгений
                  </blockquote>
                  Ведущий менеджер<br>
                  <a href="mailto:evgeny.belikov@{{linkSite}}" class="manager-phone">evgeny.belikov@{{linkSite}}</a><br>
                  <a href="tel:+7 (812) 389 55 55" class="manager-phone"> +7 (812) 389 55 55 <span class="phoneExt">доб. 1234</span></a>
                  <ul class="sp_prod">
                    <li>Растворители углеводородные D40 D60 D80 D100 (Exxsol, Nessol, Shellsol)</li>
                    <li>Растворитель Nappar TM 6</li>
                    <li>Растворитель Isopar H, L, M  </li>
                    <li>Varsol 40</li>
                    <li>Astoflex D60 (углеводородный растворитель)</li>
                    <li>Смесевые растворители для флексопечати Astoflex 8020iE, 9010iE (изопропанол/этилацетат)</li>
                    <li>Парафины нефтяные жидкие С10-С13, С14-С17</li>
                    <li>Моноэтиленгликоль МЭГ</li>
                    <li>Диэтиленгликоль ДЭГ</li>
                    <li>Триэтиленгликоль ТЭГ</li>
                    <li>Спирт изопропиловый абсолютированный (АИПС) ГОСТ 9805-84</li>
                    <li>Этилацетат ГОСТ 8981-78 марка А высший сорт</li>
                    <li>Метилизобутилкетон (MIBK)</li>
                    <li>Метилэтилкетон 99,9% (МЭК), methyl ethyl ketone (MEK), бутанон</li>
                  </ul>
                </blockquote>
 
                <blockquote class="manager2">
                  <blockquote class="manager-name">
                    Шарипов Ильдар
                  </blockquote>
                  Ведущий менеджер<br>
                  <a href="mailto:ildar.sharipov@{{linkSite}}" class="manager-phone">ildar.sharipov@{{linkSite}}</a><br>
                  <a href="tel:+7 (812) 389 55 55" class="manager-phone"> +7 (812) 389 55 55 <span class="phoneExt">доб. 1267</span></a>
                  <ul class="sp_prod">
                    <li>Ароматические</li>
                    <li>растворители Solvesso 100,150,200 / Aromatic solvents S100-A, S150, S200</li>
                    <li>Бутилгликоль BG </li>
                    <li>Бутилгликольацетат BGA</li>
                    <li>Бутилдигликоль BDG</li>
                    <li>Бутилдигликольацетат BDGA</li>
                    <li>Гексан / n-Hexane </li>
                    <li>N,N-Диметилформамид ДМФА</li>
                    <li>Двухосновной эфир (DBE) Dibasic Ester</li>
                    <li>Dowanol DPnB (бутиловый эфир дипропиленгликоля)</li>
                    <li>Dowanol DPM (метиловый эфир дипропиленгликоля)</li>
                    <li>Dowanol PnB (бутиловый эфир пропиленгликоля) </li>
                    <li>Изопропилацетат / Isopropyl acetate</li>
                    <li>Метилен хлористый / Methylene Chloride</li>
                    <li>Метоксипропанол PM</li>
                    <li>Метоксипропилацетат PMA</li>
                    <li>Н-пропанол / N-propanol</li>
                    <li>Н-пропилацетат / N-propylacetate</li>
                    <li>Смесевые растворители для флексопечати Astoflex 8020E, 9010E, 8020, 9010</li>
                    <li>Циклогексан / Cyclohexane </li>
                    <li>Этоксипропанол PE</li>
                  </ul>
                </blockquote>

                <blockquote class="manager2">
                  <blockquote class="manager-name">
                    Настенко Иван
                  </blockquote>
                  Ведущий менеджер<br>
                  <a href="mailto:ivan.nastenko@{{linkSite}}" class="manager-phone">ivan.nastenko@{{linkSite}}</a><br>
                  <a href="tel:+7 (812) 389 55 55" class="manager-phone"> +7 (812) 389 55 55 <span class="phoneExt">доб. 1228</span></a>
                  <ul class="sp_prod">
                    <li>Ацетон технический ГОСТ 2768-84</li>
                    <li>Бутиловый спирт ГОСТ 5208-81</li>
                    <li>Бутилацетат марка А ГОСТ 8981-78</li>
                    <li>Изобутиловый спирт ГОСТ 9536- 79</li>
                    <li>Метилацетат </li>
                    <li>Нефрас С2 – 80/120</li>
                    <li>Нефрас П1 – 63/75 </li>
                    <li>Ортоксилол нефтяной</li>
                    <li>Толуол нефтяной</li>
                    <li>Этилкарбитол технический сорт высший </li>
                    <li>Этилцеллозольв высший сорт ГОСТ 8313-88</li>
                    <li>Керосин ТС-1 (топливо для реактивных двигателей)</li>
                    <li>Циклогексанон технический ГОСТ 24615-81 / Cyclohexanone</li>
                  </ul>
                </blockquote>



              </blockquote>
          </blockquote>
          </div>
        <div v-if="category.manager && category.manager.length" class="feedback">
          <div class="contenrt-title">
            {{ $t('CATALOG_CATEGORY_CONTACT') }}
        </div>
          <div v-for="(manager, index) in category.manager" :key="index" class="manager">
            <div class="manager-name">
              {{ translit(manager.name) }}
            </div>
            <a :href="'tel:'+manager.phone" class="manager-phone"> {{ manager.phone }} <span v-if="manager.phoneExt" class="phoneExt">{{ $t('CONTACTS_PHONE_EXT') }} {{ manager.phoneExt }}</span></a>
            <div class="button" @click="openModalFeedback()">{{ $t('CATALOG_CATEGORY_SUBMIT_APPLICATION') }}</div>
          </div>


        </div>

        <div v-if="$i18n.locale=='ru' && category.id != 2509" class="contacts">
          <ul>
           
          </ul>

        </div>
      </div>
      <div class="wrapper-right-content registration-form">
        <form-feedback :product-name="''"/>
      </div>
      <div class="clear"></div>
    </div>
  </div>
</template>

<script src="./category-content.js"></script>

<style lang="scss"  src="./category-content.scss"></style>
