import { createRouter, createWebHistory } from '@ionic/vue-router';
import { RouteRecordRaw } from 'vue-router';
import HomePage from '../views/HomePage.vue'
import BooksListPage from '../views/BooksListPage.vue'
import AddBookPage from '../views/AddBookPage.vue'
import EditBookPage from '../views/EditBookPage.vue'
import DeleteBookPage from '../views/DeleteBookPage.vue'

const routes: Array<RouteRecordRaw> = [
  {
    path: '/',
    redirect: '/home'
  },
  {
    path: '/home',
    name: 'Home',
    component: HomePage
  },
  {
    path: '/books',
    name: 'Books',
    component: BooksListPage
  },
  {
    path: '/books/add',
    name: 'AddBook',
    component: AddBookPage
  },
  {
    path: '/books/edit/:id',
    name: 'EditBook',
    component: EditBookPage
  },
  {
    path: '/books/delete/:id',
    name: 'DeleteBook',
    component: DeleteBookPage
  }
]

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes
})

export default router
