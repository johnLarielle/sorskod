<template>
  <ion-page>
    <ion-header>
      <ion-toolbar>
        <ion-title>eLibrary</ion-title>
      </ion-toolbar>
    </ion-header>
    
    <ion-content>
      <div class="container">
        <h1>Welcome to eLibrary</h1>
        <p>Manage your book collection</p>
        
        <div class="stats">
          <ion-card>
            <ion-card-content>
              <h2>{{ totalBooks }}</h2>
              <p>Total Books</p>
            </ion-card-content>
          </ion-card>
          
          <ion-card>
            <ion-card-content>
              <h2>{{ totalAuthors }}</h2>
              <p>Authors</p>
            </ion-card-content>
          </ion-card>
        </div>
        
        <ion-button expand="block" @click="goToBooks">
          View Books
        </ion-button>
        
        <ion-button expand="block" fill="outline" @click="goToAddBook">
          Add New Book
        </ion-button>
      </div>
    </ion-content>
  </ion-page>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import {
  IonPage,
  IonHeader,
  IonToolbar,
  IonTitle,
  IonContent,
  IonButton,
  IonCard,
  IonCardContent,
} from '@ionic/vue';
import { getAllBooks } from '../services/api';

const router = useRouter();
const totalBooks = ref(0);
const totalAuthors = ref(0);

onMounted(async () => {
  try {
    const books = await getAllBooks();
    totalBooks.value = books.length;
    const authors = new Set(books.map(book => book.author));
    totalAuthors.value = authors.size;
  } catch (error) {
    console.error('Error loading stats:', error);
  }
});

const goToBooks = () => router.push('/books');
const goToAddBook = () => router.push('/books/add');
</script>

<style scoped>
.container {
  padding: 20px;
  max-width: 600px;
  margin: 0 auto;
}

h1 {
  text-align: center;
  margin: 30px 0 10px;
}

p {
  text-align: center;
  color: var(--ion-color-medium);
  margin-bottom: 30px;
}

.stats {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 15px;
  margin-bottom: 30px;
}

.stats ion-card-content {
  text-align: center;
}

.stats h2 {
  font-size: 36px;
  margin: 0;
  color: var(--ion-color-primary);
}

.stats p {
  margin: 5px 0 0;
  font-size: 14px;
}

ion-button {
  margin-bottom: 10px;
}
</style>
