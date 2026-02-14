FROM nginx:stable-alpine3.21

ARG UID
ARG GID

ENV UID=${UID}
ENV GID=${GID}

RUN apk --update add bash supervisor
RUN sed -i 's/bin\/ash/bin\/bash/g' /etc/passwd

RUN addgroup -g ${GID} --system laravel
RUN adduser -G laravel --system -D -s /bin/bash -u ${UID} laravel
RUN sed -i "s/user  nginx/user laravel/g" /etc/nginx/nginx.conf

RUN ln -sf /dev/stdout /var/log/nginx/access.log \
    && ln -sf /dev/stderr /var/log/nginx/error.log

# copy supervisor configuration
COPY ./docker/nginx/supervisord-server.conf /etc/supervisord.conf

RUN rm /var/cache/apk/*

RUN mkdir -p /var/www/html

#COPY ./supervisord-server.conf /etc/supervisord.conf

ENTRYPOINT ["/usr/bin/supervisord", "-n", "-c", "/etc/supervisord.conf"]
