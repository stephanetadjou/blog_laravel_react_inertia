import { PageProps } from '@/types';
import { Head, Link } from '@inertiajs/react';
import Nav from '@/Components/Nav';

import React from 'react'

export default function Welcome({auth,posts,canRegister}) {
  return (
    <div>
       <Nav />


        <div className="max-w-7xl mx-auto py-16 px-4 sm:py-24 sm:px-6lg:px-8">
            <div className="text-center">
                <h1 className="text-4xl font-black text-gray-800">
                    <span className="block text-indigo-700">
                        Notre Blog Communautaire
                    </span>
                </h1>
                <p className="mt-3 max-w-md mx-auto text-gray-500">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Facilis officia unde deleniti nobis iste quasi, est perspiciatis sed dolorum vero, velit exercitationem cum laboriosam sint dolorem. Similique quidem doloremque ut odit libero tempore dicta dolores, molestiae neque sapiente sint voluptas!
                </p>
                {!auth.user && canRegister && (
                    <div className="mt-5 max-w-md mx-auto sm:flex sm:justify-center md:mt-8">
                        <div className="rounded-md shadow-md">
                            <Link  href={route('register')}  className="inline-flex items-center px-4 py-2 border 
                                text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                                    Commencer
                            </Link>
                        </div>
                    </div>
                )}
            </div>
        </div>
            <div className="max-w-7xl mx-auto px-4 sm:px py-12">
                <div className="text-center mb-12">
                    <h2 className="text-center mb-12">
                        Ariticle récents
                    </h2>
                    <p className="mt-3 max-w-2xl mx-auto text-xl">
                        Les derniers articles publiés par nos utilisateurs
                    </p>
                </div>
            </div>
    </div>
  )
}
