# Dockerization

## [Organization of tasks]( https://docs.google.com/spreadsheets/d/1HibfP0ej80nildt03pZUv3qzROAa98J_KuorMbiobcI/edit#gid=0)

## [Présentation](https://docs.google.com/document/d/1VOOfVm1u7MHXxsKw6KN2AxZu4qTfj-0FXMk5Ayf0jp8/edit)

## Running on a Windows PC

1. **Clone the Repository**
   - Clone the application's git repository to a local folder.
   - Open terminal in administrator mode in the root directory of the cloned project (where the `artisan` file is located).

1. **Docker Compose**
   - Start Docker Desktop in administrator mode
   - Run the following command from the terminal opened in step 1: 
     ```
     docker-compose up -d --build
     ```

1. **Access the Application**
   - Go to `localhost:8000` or `localhost:8000/students`. The app should function now.

1. **Additional commands on website**
   - Click `php artisan key:generate`

