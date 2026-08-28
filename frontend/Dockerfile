FROM node:22-alpine AS build

WORKDIR /app
COPY frontend/package*.json ./
RUN npm ci
COPY frontend/ .

ARG VITE_CONTACT_ENDPOINT=/api/contact.php
ENV VITE_CONTACT_ENDPOINT=$VITE_CONTACT_ENDPOINT
RUN npm run build

FROM nginx:1.27-alpine
COPY --from=build /app/dist /usr/share/nginx/html
COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf
EXPOSE 80
