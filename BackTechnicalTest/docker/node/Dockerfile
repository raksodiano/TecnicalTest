FROM node:18-alpine

ARG UID
ARG GID

ENV UID=${UID}
ENV GID=${GID}
ENV TZ=America/Lima

# Instala bash, git y otras herramientas útiles
RUN apk --no-cache add bash git tzdata

# Cambia el shell por defecto a bash
RUN sed -i 's/bin\/ash/bin\/bash/g' /etc/passwd

# Instala herramientas globales si lo necesitas
RUN npm install -g gulp

# Crea el directorio de trabajo
WORKDIR /var/www/html

CMD ["tail", "-f", "/dev/null"]
