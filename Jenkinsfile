pipeline {
    agent any

    stages {
        stage('Checkout Application') {
            steps {
                checkout scm
            }
        }

        stage('Verify Docker') {
            steps {
                sh 'docker --version'
                sh 'docker compose version'
            }
        }
    }
}
