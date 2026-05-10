# SocialHub API Documentation & Frontend Architecture

## 1. API Documentation

| HTTP Method | Endpoint URL | Purpose | Required Payload (FormRequest) | Response Structure (Resource) |
|---|---|---|---|---|
| **POST** | `/api/register` | Register a new user account | `name`, `email`, `password`, `password_confirmation` | Success/Token |
| **POST** | `/api/login` | Authenticate an existing user | `email`, `password` | User Details & Token |
| **GET** | `/api/email/verify/{id}/{hash}` | Verify email address | URL Params | Success Status |
| **POST** | `/api/email/resend` | Resend email verification | None | Success Message |
| **POST** | `/api/mobile/verify` | Verify mobile phone via OTP | `code` (6 digits) | Success Message |
| **POST** | `/api/mobile/resend` | Resend mobile OTP | None | Success Message |
| **POST** | `/api/logout` | Revoke tokens & active session | None | Success Message |
| **GET** | `/api/user` | Get currently authenticated user details | None | `current user` + `profile` |
| **GET** | `/api/users` | List all users | None | Array of `UserResource` |
| **GET** | `/api/users/{user}` | Get a specific user | None | `UserResource` |
| **POST** | `/api/users` | Create a new user (Admin) | `name`, `email`, `password` | `UserResource` |
| **PUT/PATCH**| `/api/users/{user}` | Update a user | `name`, `email`, `password` (*optional*) | `UserResource` |
| **DELETE** | `/api/users/{user}` | Delete a user | None | Success Message |
| **GET** | `/api/profile` | View currently authenticated user's profile | None | `ProfileResource` |
| **POST** | `/api/profile` | Update the current user's profile | `username`, `bio`, `website`, `avatar` (file) | `ProfileResource` |
| **GET** | `/api/categories` | List all categories | None | Array of `CategoryResource` |
| **POST** | `/api/categories` | Create a category | `name` | `CategoryResource` |
| **GET** | `/api/tags` | List all tags | None | Array of `TagResource` |
| **POST** | `/api/tags` | Create a tag | `name` | `TagResource` |
| **POST** | `/api/tags/import` | Import bulk tags | CSV file | Success Message |
| **GET** | `/api/posts` | List all posts | None | Array of `PostResource` |
| **POST** | `/api/posts` | Create a new post | `title`, `content`, `image`, `category_id`, `tags`, `status` | `PostResource` |
| **GET** | `/api/posts/{post}` | View a specific post | None | `PostResource` |
| **PUT/PATCH**| `/api/posts/{post}` | Update a specific post | Fields from Request (*optional*) | `PostResource` |
| **DELETE** | `/api/posts/{post}` | Delete a specific post | None | Success Message |
| **GET** | `/api/posts/{post}/comments` | List comments for a given post | None | Array of `CommentResource` |
| **POST** | `/api/posts/{post}/comments` | Add a comment to a post | `content` | `CommentResource` |
| **GET** | `/api/comments/{comment}` | Get a specific comment | None | `CommentResource` |
| **PUT/PATCH**| `/api/comments/{comment}` | Update a comment | `content` | `CommentResource` |
| **DELETE** | `/api/comments/{comment}` | Delete a comment | None | Success Message |
| **POST** | `/api/posts/{post}/like` | Like or unlike a post | None | Liked/Unliked Status Object |

## 2. Frontend Architecture Proposal

Based on the discovered capabilities, here's a standard directory layout appropriate for React/Next.js or Vue/Nuxt.js:

```text
frontend/
├── src/
│   ├── assets/               # Static assets (images, icons, etc.)
│   ├── components/           # Reusable UI elements
│   │   ├── common/           # Generic atoms (Button, Modal, Input, Avatar)
│   │   ├── layout/           # App shells (Navbar, Sidebar, Footer)
│   │   ├── post/
│   │   │   ├── PostCard/     # Renders PostResource (author, image, content, count_like) 
│   │   │   ├── PostList/     # Renders a list/feed of posts
│   │   │   ├── LikeButton/   # Stateful button to handle like/unlike toggling
│   │   │   └── CommentItem/  # Renders CommentResource
│   │   ├── profile/
│   │   │   └── ProfileCard/  # Displays user details (Avatar, bio, website)
│   │   └── auth/             
│   │       ├── LoginForm/    # Collects `email`, `password`
│   │       ├── RegisterForm/ # Collects `name`, `email`, `password`
│   │       └── OTPForm/      # Collects `code`
│   ├── pages/                # Page route views
│   │   ├── auth/
│   │   │   ├── Login/
│   │   │   ├── Register/
│   │   │   └── VerifySteps/  # Covers mobile and email verification
│   │   ├── posts/
│   │   │   ├── Feed/         # Global timeline rendering <PostList />
│   │   │   ├── Detail/       # Specific post with full comments section
│   │   │   └── CreateEdit/   # Form handling post submission with image uploads
│   │   ├── taxonomy/         # Generic term pages
│   │   │   ├── Categories/   # Category browsing/management
│   │   │   └── Tags/         # Tags management & CSV Import handling
│   │   ├── users/
│   │   │   └── Directory/    # View to search and interact with all users
│   │   └── profile/
│   │       ├── ViewProfile/  # Read-only user personal data
│   │       └── EditProfile/  # Manage avatar, bio, username
│   ├── services/             # Axios/Fetch API connection abstraction points
│   │   ├── authApi.js        # Handles auth routes and CSRF tokens
│   │   ├── postsApi.js       # Handles posts, comments, likes
│   │   ├── usersApi.js       # Handles profiles and directory API
│   │   └── taxonomyApi.js    # Handles tags and categories
│   ├── store/                # Global State (Zustand, Redux, Pinia)
│   │   ├── authStore.js      # Keep track of `user` response globally
│   │   └── feedStore.js      # Temporary cache for main feed
│   └── utils/                # Date formatters (parsing "Y-m-d H:i"), helpers
└── package.json
```

## 3. Endpoints to Views Mapping

Here's exactly where API requests map to which frontend page or component:

| Frontend Page / Component | Consumed API Endpoints |
|---|---|
| **pages/auth/Login** | `POST /api/login` |
| **pages/auth/Register** | `POST /api/register` |
| **pages/auth/VerifySteps** | `POST /api/mobile/verify`<br>`POST /api/mobile/resend`<br>`POST /api/email/resend`<br>`GET /api/email/verify/{id}/{hash}` |
| **components/layout/Navbar** | `POST /api/logout`<br>`GET /api/user` *(Fetches session user payload to display mini-avatar)* |
| **pages/posts/Feed** | `GET /api/posts` |
| **pages/posts/CreateEdit** | `POST /api/posts` or `PUT /api/posts/{post}`<br>`GET /api/categories`<br>`GET /api/tags` *(To populate selection dropdowns)* |
| **pages/posts/Detail** | `GET /api/posts/{post}`<br>`GET /api/posts/{post}/comments` |
| **components/post/LikeButton** | `POST /api/posts/{post}/like` |
| **components/post/CommentItem**| `POST /api/posts/{post}/comments`<br>`PUT /api/comments/{comment}`<br>`DELETE /api/comments/{comment}` |
| **pages/profile/ViewProfile** | `GET /api/profile` *(Fetches ProfileResource structure)* |
| **pages/profile/EditProfile** | `POST /api/profile` *(Uses POST with FormData due to the image file upload requirement in the form request)* |
| **pages/users/Directory** | `GET /api/users` |
| **pages/taxonomy/Categories** | `GET /api/categories`<br>`POST /api/categories` |
| **pages/taxonomy/Tags** | `GET /api/tags`<br>`POST /api/tags`<br>`POST /api/tags/import` *(Upload CSV flow)* |
