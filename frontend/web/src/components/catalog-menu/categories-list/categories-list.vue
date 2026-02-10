<template>
  <div class="navigation">
   
    <client-only>
      <div class="dep-title">{{currentDepartament.title}}</div>
      <ul class="categories">
        <li v-for="category1 in categories"
            :class="{'active':addClassActive(category1)}"
            :key="category1.id">
               <span class="title"
                     @click="openCatalog($event,category1.id, category1.url)">
                   {{category1.title}}
                  <span class="arrow-menu-toggle" v-show="$i18n.locale == 'ru' || category1.children.length !== 0" @click="toggleMenuList($event,category1)">
                  </span>
               </span>
          <ul v-show="category1.children" class="subcategories sub_1">
            <li v-for="category2 in category1.children"
                :key="category2.id"
                :class="{'active':addClassActive(category2)}">
                 <span class="title"
                       @click="openCatalog($event, category2.id, category2.url)">
                   {{category2.title}}
                   <span class="arrow-menu-toggle" v-show="$i18n.locale=='ru' || category2.children.length !== 0" @click="toggleMenuList($event,category2)">
                   </span>
                 </span>
              <ul v-show="category2.children" class="subcategories sub_2">
                <li v-for="category3 in category2.children"
                    :key="category3.id"
                    :class="{'active':addClassActive(category3)}">
                     <span class="title"
                           @click="openCatalog($event, category3.id, category3.url)">
                       {{category3.title}}
                       <span class="arrow-menu-toggle" v-show="$i18n.locale=='ru' || category3.children.length !== 0" @click="toggleMenuList($event,category3)">
                       </span>
                     </span>
                  <ul v-show="category3.children"  class="subcategories sub_3">
                    <li v-for="category4 in category3.children"
                        :key="category4.id"
                        :class="{'active':addClassActive(category4)}">
                         <span class="title"
                               @click="openCatalog($event, category4.id, category4.url)">
                           {{category4.title}}
                           <span class="arrow-menu-toggle" v-show="$i18n.locale=='ru' || category4.children.length !== 0" @click="toggleMenuList($event,category4)">
                           </span>
                         </span>
                      <ul v-show="productsList[category4.id] &&(!category4.children || category4.children.length ===0) " class="products prod_1">
                        <li v-for="product4 in productsList[category4.id]"
                            @click="openProduct($event,product4, category4)"
                            :class="{'active':addClassActive(product4)}"
                            :key="product4.id"><span class="title">{{product4.title}}</span>
                        </li>
                      </ul>
                    </li>
                  </ul>
                  <ul v-show="productsList[category3.id] &&(!category3.children || category3.children.length ===0) && locale==='ru'" class="products prod_2">
                    <li v-for="product3 in productsList[category3.id]"
                        :class="{'active':addClassActive(product3)}"
                        @click="openProduct($event,product3, category3)"
                        :key="product3.id"><span class="title">{{product3.title}}</span>
                    </li>
                  </ul>
                </li>
              </ul>
              <ul v-show="productsList[category2.id] &&(!category2.children || category2.children.length ===0) && locale==='ru'" class="products prod_3">
                <li v-for="product2 in productsList[category2.id]"
                    :class="{'active':addClassActive(product2)}"
                    @click="openProduct($event,product2, category2)"
                    :key="product2.id"><span class="title">{{product2.title}}</span>
                </li>
              </ul>
            </li>
          </ul>
          <ul v-show="productsList[category1.id]  &&(!category1.children || category1.children.length ===0) && locale==='ru'" class="products prod_4">
            <li v-for="product in productsList[category1.id]"
                :class="{'active':addClassActive(product)}"
                :key="product.id"
                @click="openProduct($event,product, category1)">
              <span class="title">{{product.title}}</span>
            </li>
          </ul>
        </li>
      </ul>
      <ul class="menudep">
        <nuxt-link v-for="departamentItem in sortDepart(departaments)" :key="departamentItem.id"
                :to="localePath( { name: 'catalog-categoryName', params: { categoryName: $urlRusLat(departamentItem.url) + '-' + departamentItem.id }})">
          <li v-if="departamentItem.id !== currentDepartament.id">{{departamentItem.title}}</li>
        </nuxt-link>
     </ul>
    </client-only>
  </div>
</template>

<script src="./categories-list.js"></script>

<style scoped src="./categories-list.scss" lang="scss"></style>
