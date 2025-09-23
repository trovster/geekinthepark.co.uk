#!/bin/bash

LOCAL_DIR="."
REMOTE_USER="gitp"
REMOTE_HOST="geekinthepark.co.uk"
REMOTE_DIR="/home/gitp/public_html"
REMOTE_PORT="22"

EXCLUDES="--exclude=node_modules --exclude=cgi-bin --exclude=error_log --exclude=.DS_Store --exclude=.git --exclude=.idea --exclude=_cache"

rsync -avz -e "ssh -p $REMOTE_PORT" $EXCLUDES $LOCAL_DIR $REMOTE_USER@$REMOTE_HOST:$REMOTE_DIR
