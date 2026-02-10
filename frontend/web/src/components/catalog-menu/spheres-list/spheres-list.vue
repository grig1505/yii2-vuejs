<template>
  <div class="navigation">
    <!--<client-only>-->
      <ul class="categories">
        <!--Категории первой вложенности-->
        <li v-for="category1 in categories"
            :class="{'active':addClassActive(category1)}"
            :key="category1.id">
               <span class="title"
                     @click="toogleCatalog($event,category1.id)">
                   {{category1.title}}
                <img src="../../../assets/images/arrow-dropdown.svg" alt="">
               </span>
          <!--Категории второй вложенности-->
          <ul v-if="category1.children" class="subcategories">
            <li v-for="category2 in category1.children"
                :key="category2.id"
                :class="{'active':addClassActive(category2)}">
                 <span class="title"
                       @click="toogleCatalog($event,category2.id)">
                   {{category2.title}}
                    <img src="../../../assets/images/arrow-dropdown.svg" alt="" v-if="locale==='ru'">
                 </span>
              <!--Категории третей вложенности-->
              <ul v-if="category2.children && locale==='ru'" class="subcategories">
                <li v-for="category3 in category2.children"
                    :key="category3.id"
                    :class="{'active':addClassActive(category3)}">
                     <span class="title"
                           @click="toogleCatalog($event,category3.id)">
                       {{category3.title}}
                        <img src="../../../assets/images/arrow-dropdown.svg" alt="">
                     </span>
                  <!--Категории четвертой вложенности-->
                  <ul v-if="category3.children && locale==='ru'" class="subcategories">
                    <li v-for="category4 in category3.children"
                        :key="category4.id"
                        :class="{'active':addClassActive(category4)}">
                         <span class="title"
                               @click="toogleCatalog($event,category4.id)">
                           {{category4.title}}
                            <img src="../../../assets/images/arrow-dropdown.svg" alt="">
                         </span>
                      <!--Продукты четвертой вложенности-->
                      <ul v-if="productsList[category4.id] &&(!category4.children || category4.children.length ==0) && locale==='ru'" class="products">
                        <li v-for="product4 in productsList[category4.id]"
                            @click="openProduct($event,product4)"
                            :class="{'active':addClassActive(product4)}"
                            :key="product4.id"><span class="title">{{product4.title}}</span>
                        </li>
                      </ul>
                    </li>
                  </ul>
                  <!--Продууты третей вложенности-->
                  <ul v-if="productsList[category3.id] &&(!category3.children || category3.children.length ==0) && locale==='ru'" class="products">
                    <li v-for="product3 in productsList[category3.id]"
                        :class="{'active':addClassActive(product3)}"
                        @click="openProduct($event,product3)"
                        :key="product3.id"><span class="title">{{product3.title}}</span>
                    </li>
                  </ul>
                </li>
              </ul>
              <!--Продууты второй вложенности-->
              <ul v-if="productsList[category2.id] &&(!category2.children || category2.children.length ==0) && locale==='ru'" class="products">
                <li v-for="product2 in productsList[category2.id]"
                    :class="{'active':addClassActive(product2)}"
                    @click="openProduct($event,product2)"
                    :key="product2.id"><span class="title">{{product2.title}}</span>
                </li>
              </ul>
            </li>
          </ul>
<!--          Продууты первой вложенности-->
          <ul v-if="productsList[category1.id] &&(!category1.children || category1.children.length ==0) && locale==='ru'" class="products">
            <li v-for="product in productsList[category1.id]"
                :class="{'active':addClassActive(product)}"
                :key="product.id"
                @click="openProduct($event,product)">
              <span class="title">{{product.title}}</span>
            </li>
          </ul>
        </li>
      </ul>
    <!--</client-only>-->
  </div>
</template>

<script src="./spheres-list.js"></script>

<style scoped src="./spheres-list.scss" lang="scss"></style>
