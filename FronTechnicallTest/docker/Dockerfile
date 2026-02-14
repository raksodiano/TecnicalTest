################################
# 1: BASE IMAGE
################################
FROM node:16.20.2-alpine3.17 AS base
RUN apk add --no-cache git tzdata
RUN npm install -g serve

################################
# 2: DEPENDENCIES
################################
FROM base AS deps

WORKDIR /app
COPY ./src/package*.json ./
RUN npm ci

################################
# 3: BUILD
################################
FROM base AS builder

WORKDIR /app
COPY ./src .
COPY ./environments/.env ./.env
COPY --from=deps /app/node_modules ./node_modules

# Increase memory to avoid "heap out of memory" errors during build
ENV NODE_OPTIONS="--max-old-space-size=4096"
RUN npm run build

################################
# 4: RUNTIME
################################
FROM base AS runner

ENV TZ=America/Lima

# Create a non-root user
RUN addgroup -g 1001 -S nodejs && adduser -S nodejs -u 1001

WORKDIR /app

# Copy only the necessary files to run the app
COPY --from=builder /app/public ./public
COPY --from=builder /app/dist ./dist
COPY --from=builder /app/node_modules ./node_modules
COPY --from=builder /app/.env ./.env
COPY --from=builder /app/vue.config.js ./
COPY ./src/package.json ./

# Set ownership for necessary directories and files
RUN chown -R nodejs:nodejs /app/node_modules

# Switch to non-root user
USER nodejs

EXPOSE 3000

# Use the entrypoint script to start the app
ENTRYPOINT ["npx", "serve", "dist", "-l", "3000", "--single"]

