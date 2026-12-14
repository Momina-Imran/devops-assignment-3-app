pipeline {
    agent any

    environment {
        APP_COMPOSE = 'docker-compose.yml'
        TEST_REPO = 'https://github.com/Momina-Imran/devops-assignment-3-tests.git'
        TEST_DIR = 'selenium-tests'
        APP_URL = 'http://localhost'
        COMMIT_EMAIL = ''
    }

    stages {
        stage('Checkout Application') {
            steps {
                checkout scm

                script {
                    env.COMMIT_EMAIL = sh(
                        script: "git log -1 --format='%ae'",
                        returnStdout: true
                    ).trim()

                    echo "Commit author email: ${env.COMMIT_EMAIL}"
                }
            }
        }

        stage('Checkout Selenium Tests') {
            steps {
                dir("${TEST_DIR}") {
                    git branch: 'main',
                        url: "${TEST_REPO}"
                }
            }
        }

        stage('Verify Docker') {
            steps {
                sh '''
                    docker --version
                    docker compose version
                '''
            }
        }

        stage('Deploy Application') {
            steps {
                sh '''
                    docker compose -p assignment3 \
                        -f ${APP_COMPOSE} up -d --build

                    echo "Waiting for application..."

                    for i in $(seq 1 30); do
                        if curl -fsS ${APP_URL} > /dev/null; then
                            echo "Application is ready."
                            exit 0
                        fi
                        sleep 5
                    done

                    echo "Application did not become ready."
                    exit 1
                '''
            }
        }

        stage('Run Selenium Tests') {
            steps {
                sh '''
                    docker compose \
                        -f ${TEST_DIR}/docker-compose.yml \
                        up -d selenium

                    docker compose \
                        -f ${TEST_DIR}/docker-compose.yml \
                        run --build --rm tests \
                        pytest -v --tb=short \
                        --junitxml=results.xml
                '''
            }
        }
    }

    post {
        always {
            archiveArtifacts artifacts: 'selenium-tests/results.xml',
                allowEmptyArchive: true

            script {
                if (env.COMMIT_EMAIL?.trim()) {
                    emailext(
                        to: env.COMMIT_EMAIL,
                        subject: "Jenkins Build ${currentBuild.currentResult}: ${env.JOB_NAME} #${env.BUILD_NUMBER}",
                        body: """Hello,

Your GitHub commit triggered the Jenkins pipeline.

Job: ${env.JOB_NAME}
Build: #${env.BUILD_NUMBER}
Result: ${currentBuild.currentResult}

Application: ${env.APP_URL}

Please check Jenkins console output for details.

Regards,
Jenkins
"""
                    )
                } else {
                    echo 'Commit author email was not available.'
                }
            }
        }
    }
}
