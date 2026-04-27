# 📋 TOUS LES ENDPOINTS API COMPLETS

## Base URL
```
http://localhost:8000/api
```

---

## 🔐 AUTHENTIFICATION (`/api/auth`)

### POST - Register
```http
POST /api/auth/register
Content-Type: application/json
```

**Request Body:**
```json
{
    "email": "nouveau.client@email.com",
    "password": "password123"
}
```

**Response:**
```json
{
    "succes": true,
    "message": "Utilisateur créé avec succès",
    "donnees": {
        "id": 1,
        "email": "nouveau.client@email.com",
        "roles": ["ROLE_USER"]
    }
}
```

### POST - Login
```http
POST /api/auth/login
Content-Type: application/json
```

**Request Body:**
```json
{
    "email": "client@email.com",
    "password": "password123"
}
```

**Response:**
```json
{
    "succes": true,
    "message": "Connexion réussie",
    "donnees": {
        "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9...",
        "utilisateur": {
            "id": 1,
            "email": "client@email.com",
            "roles": ["ROLE_USER"]
        }
    }
}
```

### GET - Profil (Me)
```http
GET /api/auth/me
Authorization: Bearer {token}
```

**Response:**
```json
{
    "succes": true,
    "donnees": {
        "id": 1,
        "email": "client@email.com",
        "roles": ["ROLE_USER"]
    }
}
```

---

## 📦 PRODUITS (`/api/produits`)

### GET - Tous les produits
```http
GET /api/produits
```

**Response:**
```json
[
    {
        "id": 1,
        "nom": "Doliprane 1000mg",
        "description": "Médicament contre la douleur",
        "prix": 4.50,
        "stock": 150,
        "typeProduit": "médicament",
        "categorie": 1
    }
]
```

### GET - Produit par ID
```http
GET /api/produits/{id}
```

### POST - Créer un produit
```http
POST /api/produits
Content-Type: application/json
```

**Request Body:**
```json
{
    "nom": "Aspirine 500mg",
    "description": "Médicament anti-inflammatoire",
    "prix": 3.20,
    "stock": 200,
    "typeProduit": "médicament",
    "categorie": 1,
    "imageUrl": "https://example.com/aspirine.jpg",
    "tauxPromotion": 10
}
```

### PUT - Mettre à jour un produit
```http
PUT /api/produits/{id}
Content-Type: application/json
```

**Request Body:**
```json
{
    "nom": "Doliprane 1000mg (mis à jour)",
    "prix": 4.80,
    "stock": 120,
    "description": "Médicament contre la douleur - Formule améliorée"
}
```

### DELETE - Supprimer un produit
```http
DELETE /api/produits/{id}
```

---

## 👥 CLIENTS (`/api/clients`)

### GET - Tous les clients
```http
GET /api/clients
```

**Response:**
```json
[
    {
        "id": 1,
        "nom": "Dupont",
        "email": "jean.dupont@email.com",
        "prenom": "Jean",
        "telephone": "0612345678"
    }
]
```

### GET - Client par ID
```http
GET /api/clients/{id}
```

### POST - Créer un client
```http
POST /api/clients
Content-Type: application/json
```

**Request Body:**
```json
{
    "nom": "Durand",
    "prenom": "Sophie",
    "email": "sophie.durand@email.com",
    "motDePasse": "password123",
    "telephone": "0611223344"
}
```

### PUT - Mettre à jour un client
```http
PUT /api/clients/{id}
Content-Type: application/json
```

**Request Body:**
```json
{
    "nom": "Durand",
    "prenom": "Sophie-Marie",
    "telephone": "0611223344"
}
```

### DELETE - Supprimer un client
```http
DELETE /api/clients/{id}
```

---

## 🛒 COMMANDES (`/api/commandes`)

### GET - Toutes les commandes
```http
GET /api/commandes
```

**Response:**
```json
[
    {
        "id": 1,
        "montantTotal": 25.50,
        "statut": "en_attente",
        "client": 1
    }
]
```

### GET - Commande par ID
```http
GET /api/commandes/{id}
```

### GET - Détails d'une commande avec produits
```http
GET /api/commandes/{id}/details
```

**Response:**
```json
{
    "id": 1,
    "montantTotal": 25.50,
    "statut": "en_attente",
    "client": 1,
    "lignes": [
        {
            "id": 1,
            "produit_id": 1,
            "produit_nom": "Doliprane 1000mg",
            "quantite": 2,
            "prix": 4.50,
            "total": 9.00
        }
    ]
}
```

### POST - Créer une commande
```http
POST /api/commandes
Content-Type: application/json
```

**Request Body:**
```json
{
    "client": 1
}
```

### PUT - Mettre à jour une commande
```http
PUT /api/commandes/{id}
Content-Type: application/json
```

**Request Body:**
```json
{
    "statutCommande": "expédiée"
}
```

### DELETE - Supprimer une commande
```http
DELETE /api/commandes/{id}
```

---

## 📝 CATEGORIES (`/api/categories`)

### GET - Toutes les catégories
```http
GET /api/categories
```

**Response:**
```json
[
    {
        "id": 1,
        "nom": "Médicaments"
    },
    {
        "id": 2,
        "nom": "Matériel médical"
    }
]
```

### GET - Catégorie par ID
```http
GET /api/categories/{id}
```

### POST - Créer une catégorie
```http
POST /api/categories
Content-Type: application/json
```

**Request Body:**
```json
{
    "nom": "Vitamines et compléments"
}
```

### PUT - Mettre à jour une catégorie
```http
PUT /api/categories/{id}
Content-Type: application/json
```

**Request Body:**
```json
{
    "nom": "Médicaments et produits pharmaceutiques"
}
```

### DELETE - Supprimer une catégorie
```http
DELETE /api/categories/{id}
```

---

## 🛍️ PANIERS (`/api/paniers`)

### POST - Ajouter un produit au panier
```http
POST /api/paniers/ajouter
Content-Type: application/json
```

**Request Body:**
```json
{
    "panierId": 1,
    "produitId": 2,
    "quantite": 3
}
```

**Response:**
```json
{
    "success": true,
    "message": "Produit ajouté au panier",
    "panier_id": 1
}
```

### DELETE - Supprimer un produit du panier
```http
DELETE /api/paniers/supprimer
Content-Type: application/json
```

**Request Body:**
```json
{
    "panierId": 1,
    "produitId": 2
}
```

**Response:**
```json
{
    "success": true,
    "message": "Produit supprimé du panier"
}
```

### PUT - Modifier la quantité
```http
PUT /api/paniers/modifier
Content-Type: application/json
```

**Request Body:**
```json
{
    "panierId": 1,
    "produitId": 2,
    "quantite": 5
}
```

**Response:**
```json
{
    "success": true,
    "message": "Quantité modifiée"
}
```

### GET - Voir le panier
```http
GET /api/paniers/{id}
```

**Response:**
```json
{
    "success": true,
    "data": {
        "id": 1,
        "produits": [
            {
                "produit_id": 2,
                "quantite": 3,
                "prix": 4.50
            }
        ],
        "total": 13.50
    }
}
```

---

## 🚚 LIVRAISONS (`/api/livraisons`)

### GET - Toutes les livraisons
```http
GET /api/livraisons
```

**Response:**
```json
[
    {
        "id": 1,
        "statutLivraison": "en_attente",
        "typeLivraison": "standard",
        "fraisLivraison": 5.90,
        "commande": 1
    }
]
```

### GET - Livraison par ID
```http
GET /api/livraisons/{id}
```

### POST - Créer une livraison
```http
POST /api/livraisons
Content-Type: application/json
```

**Request Body:**
```json
{
    "commande": 1,
    "statutLivraison": "en_attente",
    "typeLivraison": "express",
    "fraisLivraison": 9.90
}
```

**Response:**
```json
{
    "id": 2,
    "message": "Livraison créée"
}
```

### PUT - Mettre à jour une livraison
```http
PUT /api/livraisons/{id}
Content-Type: application/json
```

**Request Body:**
```json
{
    "statutLivraison": "expédiée",
    "typeLivraison": "express",
    "fraisLivraison": 9.90
}
```

**Response:**
```json
{
    "message": "Livraison updated"
}
```

### DELETE - Supprimer une livraison
```http
DELETE /api/livraisons/{id}
```

**Response:**
```json
{
    "message": "Livraison supprimée avec succès"
}
```

---

## 💳 PAIEMENTS (`/api/paiements`)

### GET - Tous les paiements
```http
GET /api/paiements
```

**Response:**
```json
[
    {
        "id": 1,
        "montant": 25.50,
        "modePaiement": "carte",
        "commande": 1
    }
]
```

### GET - Paiement par ID
```http
GET /api/paiements/{id}
```

### POST - Créer un paiement
```http
POST /api/paiements
Content-Type: application/json
```

**Request Body:**
```json
{
    "commande": 1,
    "montant": 25.50,
    "modePaiement": "carte"
}
```

**Response:**
```json
{
    "id": 2,
    "message": "Paiement créé avec succès"
}
```

### PUT - Mettre à jour un paiement
```http
PUT /api/paiements/{id}
Content-Type: application/json
```

**Request Body:**
```json
{
    "montant": 30.00,
    "modePaiement": "paypal"
}
```

**Response:**
```json
{
    "message": "Paiement updated"
}
```

### DELETE - Supprimer un paiement
```http
DELETE /api/paiements/{id}
```

**Response:**
```json
{
    "message": "Paiement deleted"
}
```

---

## 📋 COMMANDES cURL COMPLÈTES

### Authentification
```bash
# Register
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "email": "nouveau.client@email.com",
    "password": "password123"
  }'

# Login
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "client@email.com",
    "password": "password123"
  }'

# Profil
curl -X GET http://localhost:8000/api/auth/me \
  -H "Authorization: Bearer VOTRE_TOKEN"
```

### Produits
```bash
# Lister tous les produits
curl -X GET http://localhost:8000/api/produits

# Créer un produit
curl -X POST http://localhost:8000/api/produits \
  -H "Content-Type: application/json" \
  -d '{
    "nom": "Ibuprofène 400mg",
    "description": "Anti-douleur et anti-inflammatoire",
    "prix": 5.90,
    "stock": 100,
    "typeProduit": "médicament",
    "categorie": 1
  }'

# Mettre à jour un produit
curl -X PUT http://localhost:8000/api/produits/1 \
  -H "Content-Type: application/json" \
  -d '{
    "prix": 4.99,
    "stock": 140
  }'

# Supprimer un produit
curl -X DELETE http://localhost:8000/api/produits/1
```

### Clients
```bash
# Lister tous les clients
curl -X GET http://localhost:8000/api/clients

# Créer un client
curl -X POST http://localhost:8000/api/clients \
  -H "Content-Type: application/json" \
  -d '{
    "nom": "Petit",
    "prenom": "Alice",
    "email": "alice.petit@email.com",
    "motDePasse": "alicePass123",
    "telephone": "0677889900"
  }'

# Mettre à jour un client
curl -X PUT http://localhost:8000/api/clients/1 \
  -H "Content-Type: application/json" \
  -d '{
    "telephone": "0612345678"
  }'

# Supprimer un client
curl -X DELETE http://localhost:8000/api/clients/1
```

### Commandes
```bash
# Lister toutes les commandes
curl -X GET http://localhost:8000/api/commandes

# Créer une commande
curl -X POST http://localhost:8000/api/commandes \
  -H "Content-Type: application/json" \
  -d '{
    "client": 1
  }'

# Voir les détails d'une commande
curl -X GET http://localhost:8000/api/commandes/1/details

# Mettre à jour le statut d'une commande
curl -X PUT http://localhost:8000/api/commandes/1 \
  -H "Content-Type: application/json" \
  -d '{
    "statutCommande": "expédiée"
  }'

# Supprimer une commande
curl -X DELETE http://localhost:8000/api/commandes/1
```

### Catégories
```bash
# Lister toutes les catégories
curl -X GET http://localhost:8000/api/categories

# Créer une catégorie
curl -X POST http://localhost:8000/api/categories \
  -H "Content-Type: application/json" \
  -d '{
    "nom": "Vitamines et compléments"
  }'

# Mettre à jour une catégorie
curl -X PUT http://localhost:8000/api/categories/1 \
  -H "Content-Type: application/json" \
  -d '{
    "nom": "Médicaments et produits pharmaceutiques"
  }'

# Supprimer une catégorie
curl -X DELETE http://localhost:8000/api/categories/1
```

### Paniers
```bash
# Ajouter un produit au panier
curl -X POST http://localhost:8000/api/paniers/ajouter \
  -H "Content-Type: application/json" \
  -d '{
    "panierId": 1,
    "produitId": 2,
    "quantite": 3
  }'

# Supprimer un produit du panier
curl -X DELETE http://localhost:8000/api/paniers/supprimer \
  -H "Content-Type: application/json" \
  -d '{
    "panierId": 1,
    "produitId": 2
  }'

# Modifier la quantité
curl -X PUT http://localhost:8000/api/paniers/modifier \
  -H "Content-Type: application/json" \
  -d '{
    "panierId": 1,
    "produitId": 2,
    "quantite": 5
  }'

# Voir le panier
curl -X GET http://localhost:8000/api/paniers/1
```

### Livraisons
```bash
# Lister toutes les livraisons
curl -X GET http://localhost:8000/api/livraisons

# Créer une livraison
curl -X POST http://localhost:8000/api/livraisons \
  -H "Content-Type: application/json" \
  -d '{
    "commande": 1,
    "statutLivraison": "en_attente",
    "typeLivraison": "express",
    "fraisLivraison": 9.90
  }'

# Mettre à jour une livraison
curl -X PUT http://localhost:8000/api/livraisons/1 \
  -H "Content-Type: application/json" \
  -d '{
    "statutLivraison": "expédiée"
  }'

# Supprimer une livraison
curl -X DELETE http://localhost:8000/api/livraisons/1
```

### Paiements
```bash
# Lister tous les paiements
curl -X GET http://localhost:8000/api/paiements

# Créer un paiement
curl -X POST http://localhost:8000/api/paiements \
  -H "Content-Type: application/json" \
  -d '{
    "commande": 1,
    "montant": 25.50,
    "modePaiement": "carte"
  }'

# Mettre à jour un paiement
curl -X PUT http://localhost:8000/api/paiements/1 \
  -H "Content-Type: application/json" \
  -d '{
    "montant": 30.00,
    "modePaiement": "paypal"
  }'

# Supprimer un paiement
curl -X DELETE http://localhost:8000/api/paiements/1
```

---

## 📊 Codes d'erreur

- **200**: Succès
- **201**: Créé avec succès
- **400**: Requête invalide (champs manquants, email déjà utilisé)
- **401**: Non autorisé (token invalide, login requis)
- **404**: Ressource non trouvée
- **500**: Erreur serveur

---

## 🔧 Variables d'environnement Postman

```json
{
    "baseUrl": "http://localhost:8000/api",
    "authToken": "",
    "clientId": "1",
    "produitId": "1",
    "commandeId": "1",
    "panierId": "1"
}
```

---

## 💡 Notes importantes

1. **Authentification**: Les routes protégées nécessitent `Authorization: Bearer {token}`
2. **Validation**: Vérifiez tous les champs requis avant les requêtes POST/PUT
3. **Relations**: Assurez-vous que les IDs référencés existent (client, commande, produit, etc.)
4. **CORS**: Configurez CORS pour les requêtes frontend
5. **Base de données**: Les données doivent exister pour pouvoir les récupérer
