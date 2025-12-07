<template>
  <ion-page>
    <ion-header>
      <ion-toolbar>
        <ion-buttons slot="start">
          <ion-back-button default-href="/home"></ion-back-button>
        </ion-buttons>
        <ion-title>Books</ion-title>
        <ion-buttons slot="end">
          <ion-button @click="goToAddBook">
            <ion-icon slot="icon-only" :icon="add"></ion-icon>
          </ion-button>
        </ion-buttons>
      </ion-toolbar>
    </ion-header>
    
    <ion-content>
      <ion-refresher slot="fixed" @ionRefresh="handleRefresh">
        <ion-refresher-content></ion-refresher-content>
      </ion-refresher>
      
      <div v-if="loading" class="loading">
        <ion-spinner></ion-spinner>
        <p>Loading books...</p>
      </div>
      
      <div v-else-if="books.length === 0" class="empty">
        <p>No books yet. Add your first book!</p>
        <ion-button @click="goToAddBook">Add Book</ion-button>
      </div>
      
      <div v-else class="container">
        <ion-searchbar 
          v-model="searchQuery" 
          placeholder="Search books..."
        ></ion-searchbar>
        
        <p class="count">{{ filteredBooks.length }} book(s) found</p>
        
        <ion-card v-for="book in filteredBooks" :key="book.id">
          <ion-card-header>
            <ion-card-title>{{ book.title }}</ion-card-title>
            <ion-card-subtitle>{{ book.author }}</ion-card-subtitle>
          </ion-card-header>
          
          <ion-card-content>
            <p v-if="book.genre"><strong>Genre:</strong> {{ book.genre }}</p>
            <p v-if="book.published_year"><strong>Year:</strong> {{ book.published_year }}</p>
            <p v-if="book.description">{{ truncate(book.description, 100) }}</p>
            
            <div class="actions">
              <ion-button size="small" @click="viewBook(book)">View</ion-button>
              <ion-button size="small" color="warning" @click="editBook(book.id!)">Edit</ion-button>
              <ion-button size="small" color="danger" @click="confirmDelete(book)">Delete</ion-button>
            </div>
          </ion-card-content>
        </ion-card>
      </div>
    </ion-content>
  </ion-page>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import {
  IonPage,
  IonHeader,
  IonToolbar,
  IonTitle,
  IonContent,
  IonButton,
  IonButtons,
  IonBackButton,
  IonCard,
  IonCardHeader,
  IonCardTitle,
  IonCardSubtitle,
  IonCardContent,
  IonIcon,
  IonSpinner,
  IonSearchbar,
  IonRefresher,
  IonRefresherContent,
  alertController,
  toastController,
} from '@ionic/vue';
import { add } from 'ionicons/icons';
import { getAllBooks, deleteBook, type Book } from '../services/api';

const router = useRouter();
const books = ref<Book[]>([]);
const loading = ref(true);
const searchQuery = ref('');

onMounted(async () => {
  await loadBooks();
});

const loadBooks = async () => {
  try {
    loading.value = true;
    books.value = await getAllBooks();
  } catch (error) {
    const toast = await toastController.create({
      message: 'Failed to load books',
      duration: 2000,
      color: 'danger',
    });
    await toast.present();
  } finally {
    loading.value = false;
  }
};

const filteredBooks = computed(() => {
  if (!searchQuery.value) return books.value;
  const query = searchQuery.value.toLowerCase();
  return books.value.filter(book => 
    book.title.toLowerCase().includes(query) ||
    book.author.toLowerCase().includes(query) ||
    (book.genre && book.genre.toLowerCase().includes(query))
  );
});

const handleRefresh = async (event: any) => {
  await loadBooks();
  event.target.complete();
};

const truncate = (text: string, length: number): string => {
  if (text.length <= length) return text;
  return text.substring(0, length) + '...';
};

const goToAddBook = () => router.push('/books/add');
const editBook = (id: number) => router.push(`/books/edit/${id}`);

const viewBook = async (book: Book) => {
  let message = '';
  if (book.isbn) message += `ISBN: ${book.isbn}\n`;
  if (book.published_year) message += `Year: ${book.published_year}\n`;
  if (book.genre) message += `Genre: ${book.genre}\n`;
  if (book.description) message += `\n${book.description}`;
  
  const alert = await alertController.create({
    header: book.title,
    subHeader: `by ${book.author}`,
    message: message || 'No additional information available.',
    buttons: ['Close'],
  });
  await alert.present();
};

const confirmDelete = async (book: Book) => {
  const alert = await alertController.create({
    header: 'Delete Book',
    message: `Delete "${book.title}"?`,
    buttons: [
      { text: 'Cancel', role: 'cancel' },
      {
        text: 'Delete',
        role: 'destructive',
        handler: async () => {
          try {
            await deleteBook(book.id!);
            books.value = books.value.filter(b => b.id !== book.id);
            const toast = await toastController.create({
              message: 'Book deleted',
              duration: 2000,
              color: 'success',
            });
            await toast.present();
          } catch (error) {
            const toast = await toastController.create({
              message: 'Failed to delete book',
              duration: 2000,
              color: 'danger',
            });
            await toast.present();
          }
        },
      },
    ],
  });
  await alert.present();
};
</script>

<style scoped>
.container {
  padding: 10px;
  max-width: 800px;
  margin: 0 auto;
}

.loading, .empty {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  height: 100%;
  padding: 40px;
  text-align: center;
}

.count {
  padding: 0 16px;
  color: var(--ion-color-medium);
  font-size: 14px;
}

.actions {
  display: flex;
  gap: 8px;
  margin-top: 15px;
}

ion-card {
  margin-bottom: 15px;
}
</style>

