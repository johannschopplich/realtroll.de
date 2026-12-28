# syntax=docker/dockerfile:1

# EasyRPG's buildscripts pin this emsdk version.
FROM emscripten/emsdk:5.0.5 AS build

RUN apt-get update \
  && apt-get install -y --no-install-recommends \
    autoconf automake build-essential bzip2 curl libtool meson ninja-build patch pkg-config unzip xz-utils \
  && rm -rf /var/lib/apt/lists/*

# The libraries change rarely, so they get their own cached layer.
# The buildscripts clone liblcf from its default branch.
ARG BUILDSCRIPTS_REF=5b0a7bc1e16c5eb3c06ff14c63b6aef9293df3fb
ARG LIBLCF_REF=0.8.2
WORKDIR /buildscripts
RUN git init -q \
  && git fetch -q --depth 1 https://github.com/EasyRPG/buildscripts.git "$BUILDSCRIPTS_REF" \
  && git checkout -q FETCH_HEAD \
  && cd emscripten \
  && export BUILD_LIBLCF=1 \
  && ./1_download_library.sh \
  && git -C liblcf checkout -q "$LIBLCF_REF" \
  && ./2_build_toolchain.sh \
  && ./3_cleanup.sh

ARG PLAYER_REPO=https://github.com/EasyRPG/Player.git
ARG PLAYER_REF=0.8.2
WORKDIR /player
RUN git init -q \
  && git fetch -q --depth 1 "$PLAYER_REPO" "$PLAYER_REF" \
  && git checkout -q FETCH_HEAD \
  && emcmake cmake -B build -G Ninja \
    -DCMAKE_BUILD_TYPE=Release \
    -DCMAKE_PREFIX_PATH=/buildscripts/emscripten \
    -DCMAKE_FIND_ROOT_PATH_MODE_LIBRARY=BOTH \
    -DCMAKE_FIND_ROOT_PATH_MODE_INCLUDE=BOTH \
    -DCMAKE_FIND_ROOT_PATH_MODE_PACKAGE=BOTH \
    -DPLAYER_JS_OUTPUT_NAME=index \
  && cmake --build build

FROM scratch
COPY --from=build --chmod=644 /player/build/index.js /player/build/index.wasm /
