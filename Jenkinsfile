pipeline {
    agent any

    options {
        timestamps()
        disableConcurrentBuilds()
    }

    environment {
        IMAGE_NAME = 'calcspace'
        CONTAINER_NAME = 'calcspace-app'
        APP_PORT = '8082'
    }

    stages {
        stage('Validate and Test') {
            steps {
                sh '''
                    set -eu

                    docker build \
                        --target test \
                        --tag calcspace-test:${BUILD_NUMBER} .
                '''
            }
        }

        stage('Build Application') {
            steps {
                sh '''
                    set -eu

                    docker build \
                        --target runtime \
                        --tag ${IMAGE_NAME}:${BUILD_NUMBER} .
                '''
            }
        }

        stage('Deploy') {
            steps {
                sh '''
                    set -eu

                    # Remove only the previous CalcSpace container.
                    docker rm -f ${CONTAINER_NAME} 2>/dev/null || true

                    docker run -d \
                        --name ${CONTAINER_NAME} \
                        --restart unless-stopped \
                        -p ${APP_PORT}:80 \
                        ${IMAGE_NAME}:${BUILD_NUMBER}

                    # Wait for the application health endpoint.
                    healthy=0
                    for attempt in $(seq 1 15); do
                        if docker exec ${CONTAINER_NAME} \
                            php -r '$r=@file_get_contents("http://127.0.0.1/health.php"); exit(($r !== false && strpos($r, "\\"status\\":\\"UP\\"") !== false) ? 0 : 1);'
                        then
                            healthy=1
                            break
                        fi
                        sleep 2
                    done

                    if [ "$healthy" -ne 1 ]; then
                        docker logs ${CONTAINER_NAME} || true
                        docker rm -f ${CONTAINER_NAME} || true
                        echo "CalcSpace health check failed."
                        exit 1
                    fi

                    echo "CalcSpace deployed successfully on port ${APP_PORT}."
                '''
            }
        }
    }

    post {
        success {
            echo 'CI/CD successful: tests passed and CalcSpace was deployed.'
        }
        failure {
            echo 'CI/CD failed. Check the stage logs before deploying again.'
        }
        always {
            echo 'CalcSpace pipeline finished.'
        }
    }
}
