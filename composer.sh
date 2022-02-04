#!/bin/bash
 docker run --rm --interactive --tty --volume $PWD:/app --user $(id -u):$(id -g) composer:2.0 composer $1
